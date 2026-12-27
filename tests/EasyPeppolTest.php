<?php

declare(strict_types=1);

namespace EasyPeppol\Tests;

use EasyPeppol\ApiError;
use EasyPeppol\EasyPeppol;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class EasyPeppolTest extends TestCase
{
    private const ID = 'bd9f47f3-7bc4-4760-a1dc-8c33df6496f3';
    private const INVOICE = ['idempotencyKey' => 'invoice-1', 'body' => ['xml' => 'PEludm9pY2UvPg==']];

    private static string $folder;
    private static string $url;
    /** @var resource */
    private static $server;
    private EasyPeppol $peppol;

    public static function setUpBeforeClass(): void
    {
        self::$folder = sys_get_temp_dir() . '/easypeppol-' . bin2hex(random_bytes(8));
        mkdir(self::$folder);
        // Port 0 is a free one, which the first line that it logs has.
        self::$server = proc_open(
            [PHP_BINARY, '-S', '127.0.0.1:0', __DIR__ . '/server.php'],
            [1 => ['file', self::$folder . '/output', 'w'], 2 => ['pipe', 'w']],
            $pipes,
            null,
            ['API_FOLDER' => self::$folder] + getenv(),
        );
        preg_match('~http://[\d.]+:\d+~', (string) fgets($pipes[2]), $found);
        self::$url = $found[0];
        // What it logs after that has to go somewhere too.
        stream_set_blocking($pipes[2], false);
    }

    public static function tearDownAfterClass(): void
    {
        proc_terminate(self::$server);
        array_map(unlink(...), glob(self::$folder . '/*'));
        rmdir(self::$folder);
    }

    protected function setUp(): void
    {
        $this->peppol = new EasyPeppol(apiKey: 'fs_test_key', baseUrl: self::$url);
    }

    private function answer(array ...$answers): void
    {
        file_put_contents(self::$folder . '/requests', '');
        file_put_contents(self::$folder . '/answers', json_encode($answers));
    }

    private static function json(mixed $body, int $status = 200, string ...$headers): array
    {
        return ['status' => $status, 'headers' => $headers, 'body' => $body];
    }

    private static function submission(string $status, array $fields = []): array
    {
        return self::json(['data' => ['submissionId' => self::ID, 'status' => $status] + $fields]);
    }

    /** @return list<array{request: string, headers: array<string, string>, body: string}> */
    private function requests(): array
    {
        return array_map(
            static fn (string $line) => json_decode($line, true),
            file(self::$folder . '/requests', FILE_IGNORE_NEW_LINES),
        );
    }

    public function testSendsAnInvoiceAndRequestsItsStatus(): void
    {
        $this->answer(self::submission('sending', ['success' => true]), self::submission('delivered'));
        $sent = $this->peppol->sendInvoice(...self::INVOICE)['data'];
        self::assertSame(['submissionId' => self::ID, 'status' => 'sending', 'success' => true], $sent);
        $status = $this->peppol->getStatus(submissionId: $sent['submissionId'])['data'];
        self::assertSame('delivered', $status['status']);

        [$send, $check] = $this->requests();
        self::assertSame('POST /v1/peppol/invoice', $send['request']);
        self::assertSame('Bearer fs_test_key', $send['headers']['authorization']);
        self::assertSame('invoice-1', $send['headers']['idempotency-key']);
        self::assertSame('application/json', $send['headers']['content-type']);
        self::assertMatchesRegularExpression('~^easypeppol-php/\d+\.\d+\.\d+$~', $send['headers']['user-agent']);
        self::assertSame('{"xml":"PEludm9pY2UvPg=="}', $send['body']);
        self::assertSame('GET /v1/peppol/invoice/' . self::ID, $check['request']);
    }

    public function testSendsTheInvoiceThatItReadBackAsItCame(): void
    {
        // A field that this version does not know must not get lost.
        $invoice = [
            'number' => 'ABCD.0001',
            'newField' => ['a_b' => null],
            'note' => 'é€',
            'lines' => [['quantity' => 0.1, 'unitPrice' => 1234567.89], ['quantity' => 3]],
            'vat' => [],
        ];
        $this->answer(
            self::submission('awaiting_approval', ['review' => ['invoice' => $invoice]]),
            self::submission('sending'),
        );
        $read = $this->peppol->getStatus(submissionId: self::ID)['data']['review']['invoice'];
        $this->peppol->approvePdf(submissionId: self::ID, body: ['invoice' => $read]);
        self::assertSame(['invoice' => $invoice], json_decode($this->requests()[1]['body'], true));
    }

    public function testApprovesAnInvoiceWithoutChanges(): void
    {
        $this->answer(self::submission('sending'), self::submission('sending'));
        // As a list, the API would refuse it.
        $this->peppol->approvePdf(submissionId: self::ID, body: []);
        $this->peppol->approvePdf(submissionId: self::ID);
        [$empty, $without] = $this->requests();
        self::assertSame('{}', $empty['body']);
        self::assertSame('', $without['body']);
        self::assertSame('0', $without['headers']['content-length']);
        self::assertArrayNotHasKey('content-type', $without['headers']);
    }

    public function testGivesAnErrorOfTheApiAsAnApiError(): void
    {
        $problems = [['code' => 'total', 'field' => 'lines', 'message' => 'Wrong', 'blocking' => true]];
        $this->answer(self::json([
            'code' => 'duplicate_invoice',
            'message' => 'This invoice number was already sent.',
            'requestId' => self::ID,
            'submissionId' => self::ID,
            'problems' => $problems,
        ], 409));
        try {
            $this->peppol->sendInvoice(...self::INVOICE);
            self::fail('There was no error');
        } catch (ApiError $error) {
            self::assertSame('This invoice number was already sent.', $error->getMessage());
            self::assertSame(409, $error->status);
            self::assertSame('duplicate_invoice', $error->errorCode);
            self::assertSame(self::ID, $error->requestId);
            self::assertSame(self::ID, $error->submissionId);
            self::assertSame($problems, $error->problems);
            self::assertNull($error->errors);
            self::assertNull($error->retryAfter);
            // PHP takes only a number as the code of another exception.
            self::assertSame(409, (new \RuntimeException('Mine', $error->getCode(), $error))->getCode());
        }
        self::assertCount(1, $this->requests());
    }

    public function testRepeatsTheSameRequestAfterALimit(): void
    {
        $limited = ['code' => 'rate_limit_exceeded', 'message' => 'Too many requests'];
        $this->answer(self::json($limited, 429, 'Retry-After: 1'), self::submission('sending'));
        $this->peppol->sendInvoice(...self::INVOICE);
        [$first, $second] = $this->requests();
        self::assertSame($first, $second);
    }

    public function testGivesTheReceivedDocumentsOfAllPages(): void
    {
        $this->answer(
            self::json(['data' => [['documentId' => '1']], 'nextCursor' => 'a&b']),
            self::json(['data' => [['documentId' => '2']], 'nextCursor' => null]),
        );
        // With the keys, so that no page takes the place of another.
        $found = iterator_to_array($this->peppol->listReceivedDocumentsAll(fetched: false));
        self::assertSame([['documentId' => '1'], ['documentId' => '2']], $found);
        self::assertSame([
            'GET /v1/peppol/received-documents?fetched=false&limit=100',
            'GET /v1/peppol/received-documents?fetched=false&limit=100&cursor=a%26b',
        ], array_column($this->requests(), 'request'));
    }

    public function testSendsAnInvoiceAndWaitsUntilItIsSent(): void
    {
        $this->answer(self::submission('sending'), self::submission('sending', ['sent' => true]));
        self::assertSame(
            ['data' => ['submissionId' => self::ID, 'status' => 'sent']],
            $this->peppol->sendAndWait(...self::INVOICE),
        );
    }

    public function testStopsWhenTheTimeIsUp(): void
    {
        $this->answer(self::submission('sending'));
        $start = hrtime(true);
        // The check is after a second, so a busy computer has time to make it.
        $answer = $this->peppol->sendAndWait(...self::INVOICE, timeout: 4);
        self::assertSame('sending', $answer['data']['status']);
        self::assertLessThan(7, (hrtime(true) - $start) / 1e9);
        self::assertCount(2, $this->requests());
    }

    public function testUsesTheGivenCurlExec(): void
    {
        $called = [];
        $peppol = new EasyPeppol(
            apiKey: 'fs_test_key',
            baseUrl: self::$url,
            curlExec: function (\CurlHandle $curl) use (&$called): string|bool {
                $answer = curl_exec($curl);
                $called[] = curl_getinfo($curl, CURLINFO_RESPONSE_CODE);
                return $answer;
            },
        );
        $this->answer(self::submission('sending'), self::submission('delivered'));
        $peppol->sendAndWait(...self::INVOICE);
        self::assertSame([200, 200], $called);
    }

    public function testGivesAnotherErrorWithoutAnAnswer(): void
    {
        // Nothing listens on this port.
        $peppol = new EasyPeppol(apiKey: 'fs_test_key', baseUrl: 'http://127.0.0.1:1');
        try {
            $peppol->sendInvoice(...self::INVOICE);
            self::fail('There was no error');
        } catch (\RuntimeException $error) {
            self::assertNotInstanceOf(ApiError::class, $error);
            self::assertStringStartsWith('The API gave no answer: ', $error->getMessage());
            self::assertSame(CURLE_COULDNT_CONNECT, $error->getCode());
        }
    }

    public function testKeepsTheKeyOutOfDumpsAndStackTraces(): void
    {
        ob_start();
        var_dump($this->peppol);
        $dumps = [ob_get_clean(), print_r($this->peppol, true), var_export($this->peppol, true)];
        // With the arguments of each step, as a crash report can have them.
        self::assertSame('0', ini_get('zend.exception_ignore_args'));
        try {
            (static fn () => new EasyPeppol(apiKey: "fs_test\nkey"))();
        } catch (\InvalidArgumentException $error) {
            $dumps[] = print_r($error->getTrace()[0], true) . print_r($error->getTrace()[1], true);
        }
        self::assertCount(4, $dumps);
        foreach ($dumps as $dump) {
            self::assertStringNotContainsString('fs_test', $dump);
        }
        // Such as with a job for a queue.
        $this->expectExceptionMessage('SensitiveParameterValue');
        serialize($this->peppol);
    }

    #[DataProvider('mistakes')]
    public function testSendsNothingAfterAMistake(array $mistake): void
    {
        $this->answer();
        try {
            $this->peppol->sendAndWait(...[...self::INVOICE, ...$mistake]);
            self::fail('There was no error');
        } catch (\InvalidArgumentException | \JsonException | \TypeError) {
            self::assertSame([], $this->requests());
        }
    }

    public static function mistakes(): iterable
    {
        yield 'no key' => [['idempotencyKey' => '']];
        yield 'another header in the key' => [['idempotencyKey' => "a\r\nX-Other: b"]];
        yield 'text as the timeout' => [['timeout' => '1.3']];
        yield 'no end' => [['timeout' => INF]];
        yield 'a file without base64' => [['body' => ['xml' => "\xff\xfe"]]];
        yield 'not a number' => [['body' => ['xml' => '', 'number' => NAN]]];
    }

    public function testNeedsAnApiKey(): void
    {
        foreach ([null, false, '', ' ', "fs_test\nkey"] as $key) {
            try {
                new EasyPeppol(apiKey: $key);
                self::fail('There was no error');
            } catch (\InvalidArgumentException $error) {
                self::assertSame('apiKey is missing or not valid', $error->getMessage());
            }
        }
    }

    public function testCanBeReplacedInTheTestsOfACaller(): void
    {
        $peppol = $this->createStub(EasyPeppol::class);
        $peppol->method('listTestInvoices')->willReturn(['data' => []]);
        self::assertSame(['data' => []], $peppol->listTestInvoices());
    }
}
