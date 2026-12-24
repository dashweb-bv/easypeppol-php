<?php

declare(strict_types=1);

namespace EasyPeppol;

/**
 * Makes the requests of the client.
 *
 * @internal
 */
final class Http
{
    private const MAX_WAIT_SECONDS = 60;
    // Long enough to send large files over a slow connection.
    private const TIME_LIMIT_SECONDS = 5 * 60;

    // In this, a dump of the client does not show the key.
    private readonly \SensitiveParameterValue $apiKey;
    private readonly \Closure $curlExec;
    private float $timeLimit = self::TIME_LIMIT_SECONDS;

    public function __construct(
        private readonly string $userAgent,
        #[\SensitiveParameter] string|false|null $apiKey,
        private readonly string $baseUrl,
        private int $maxRetries,
        ?callable $curlExec,
    ) {
        $apiKey = trim((string) $apiKey);
        if (!preg_match('/^[\x21-\x7e]+$/D', $apiKey)) {
            throw new \InvalidArgumentException('apiKey is missing or not valid');
        }
        $this->apiKey = new \SensitiveParameterValue($apiKey);
        $this->curlExec = \Closure::fromCallable($curlExec ?? curl_exec(...));
    }

    /** The same, but it repeats nothing and waits for this number of seconds. */
    public function once(float $timeLimit): self
    {
        $http = clone $this;
        $http->maxRetries = 0;
        $http->timeLimit = min($timeLimit, self::TIME_LIMIT_SECONDS);
        return $http;
    }

    /**
     * The answer of the API, or an ApiError.
     *
     * @param non-empty-string $method
     * @param array<string, string> $path
     * @param array<string, bool|int|string|null> $query
     * @param array<string, mixed>|null $body
     */
    public function request(
        string $method,
        string $route,
        array $path = [],
        array $query = [],
        ?array $body = null,
        ?string $idempotencyKey = null,
    ): mixed {
        foreach ($path as $name => $value) {
            // An empty ID would call another route.
            if (!preg_match('/^[A-Za-z0-9_-]+$/D', $value)) {
                throw new \InvalidArgumentException("$name is missing or not valid");
            }
            $route = str_replace("{{$name}}", $value, $route);
        }
        // The rule of the API. curl would leave out an empty header, and make another
        // header of a second line.
        if ($idempotencyKey !== null && !preg_match('/^[\x21-\x7e]+$/D', $idempotencyKey)) {
            throw new \InvalidArgumentException('idempotencyKey is missing or not valid');
        }
        $url = rtrim($this->baseUrl, '/') . $route;
        // It leaves out null, and would write a boolean as 0 or 1.
        $given = http_build_query(
            array_map(static fn ($value) => is_bool($value) ? var_export($value, true) : $value, $query),
            '',
            '&',
        );
        if ($given !== '') {
            $url .= "?$given";
        }
        // An object, because an empty array would become a list.
        $json = $body === null
            ? null
            : json_encode((object) $body, JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES);

        for ($retries = 0; ; $retries++) {
            [$status, $headers, $content] = $this->send($method, $url, $json, $idempotencyKey);
            $retryAfter = preg_match('/^[1-9]\d*$/D', $headers['retry-after'] ?? '')
                ? (int) $headers['retry-after']
                : null;
            // Only a request over a limit was certainly not carried out.
            if (
                $status !== 429
                || $retries >= $this->maxRetries
                || $retryAfter === null
                || $retryAfter > self::MAX_WAIT_SECONDS
            ) {
                break;
            }
            sleep($retryAfter);
        }

        // A server in between can answer with a page or with JSON of its own.
        $answer = json_decode($content, true);
        $answer = is_array($answer) ? $answer : [];
        if ($status >= 200 && $status < 300 && array_key_exists('data', $answer)) {
            return $answer;
        }
        $given = static fn (string $name, string $type): mixed =>
            get_debug_type($answer[$name] ?? null) === $type ? $answer[$name] : null;
        throw new ApiError(
            message: $given('message', 'string') ?? "The API answered with HTTP status $status",
            status: $status,
            errorCode: $given('code', 'string'),
            errors: $given('errors', 'array'),
            requestId: $given('requestId', 'string') ?? $headers['x-request-id'] ?? null,
            retryAfter: $retryAfter,
            submissionId: $given('submissionId', 'string'),
            problems: $given('problems', 'array'),
        );
    }

    /**
     * The status, the headers and the content of the answer.
     *
     * @param non-empty-string $method
     * @return array{int, array<string, string>, string}
     */
    private function send(string $method, string $url, ?string $json, ?string $idempotencyKey): array
    {
        $headers = [
            'Authorization: Bearer ' . $this->apiKey->getValue(),
            "User-Agent: $this->userAgent",
        ];
        if ($idempotencyKey !== null) {
            $headers[] = "Idempotency-Key: $idempotencyKey";
        }
        $options = [];
        if ($method !== 'GET') {
            // Without content, curl would still say that it sends a form.
            $headers[] = 'Content-Type:' . ($json === null ? '' : ' application/json');
            $options[CURLOPT_POSTFIELDS] = $json ?? '';
        }
        $answer = [];
        // A new one for each request: on a connection that it already used, curl can
        // repeat a request by itself.
        $curl = curl_init($url);
        curl_setopt_array($curl, $options + [
            CURLOPT_CUSTOMREQUEST => $method,
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HEADERFUNCTION => static function (\CurlHandle $curl, string $line) use (&$answer): int {
                // Before the answer itself, a proxy can have given one.
                if (str_starts_with($line, 'HTTP/')) {
                    $answer = [];
                }
                [$name, $value] = explode(':', $line, 2) + [1 => ''];
                $answer[strtolower($name)] = trim($value);
                return strlen($line);
            },
            // For the whole request. 0 would be no limit.
            CURLOPT_TIMEOUT_MS => max(1, (int) ceil($this->timeLimit * 1000)),
            // Without this, a limit of less than a second can fail at once.
            CURLOPT_NOSIGNAL => true,
        ]);
        $content = ($this->curlExec)($curl);
        if (!is_string($content)) {
            throw new \RuntimeException('The API gave no answer: ' . curl_error($curl), curl_errno($curl));
        }
        return [curl_getinfo($curl, CURLINFO_RESPONSE_CODE), $answer, $content];
    }

    /**
     * The records of all pages, one page at a time.
     *
     * @template Item
     * @param callable(string|null): array{data: list<Item>, nextCursor?: string|null} $getPage
     * @return \Generator<int, Item>
     */
    public static function allPages(callable $getPage): \Generator
    {
        $cursor = null;
        do {
            $page = $getPage($cursor);
            // Not `yield from`, which starts at key 0 again with every page.
            foreach ($page['data'] as $item) {
                yield $item;
            }
            $cursor = $page['nextCursor'] ?? null;
        } while ($cursor !== null && $cursor !== '');
    }
}
