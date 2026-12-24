<?php

declare(strict_types=1);

namespace EasyPeppol;

/**
 * The API with one API key. Use it on a server only.
 *
 * Give the parameters of a method by name, because a new version can add one in
 * every place.
 *
 * @phpstan-import-type PeppolInvoiceDetailsRequest from Types
 * @phpstan-import-type PeppolInvoiceRequest from Types
 *
 * @phpstan-type SendAndWaitResponse array{
 *     data: array{
 *         submissionId: string,
 *         // `sending` when the time was up before it was known.
 *         status: 'sent'|'sending'|'delivered'|'failed'|'unconfirmed',
 *         errorMessage?: string,
 *     },
 * }
 */
class EasyPeppol extends Operations
{
    private const FIRST_PAUSE_SECONDS = 1;
    private const LONGEST_PAUSE_SECONDS = 5;
    private const LONGEST_CHECK_SECONDS = 30;

    /**
     * @param string|false|null $apiKey Starts with `fs_test_` or `fs_live_`, which decides
     *     between Test and Live.
     * @param string $baseUrl The address of the API, when it is another one than the default.
     * @param int $maxRetries How often a request that goes over a limit is repeated, after the
     *     wait that the API asks for: 2 times by default. A wait of more than a minute gives the
     *     error at once.
     * @param (callable(\CurlHandle): (string|bool))|null $curlExec Your own `curl_exec`, such as
     *     one with a proxy or a log.
     */
    public function __construct(
        #[\SensitiveParameter] string|false|null $apiKey,
        string $baseUrl = 'https://api.budgetinvoice.com',
        int $maxRetries = 2,
        ?callable $curlExec = null,
    ) {
        parent::__construct(new Http(self::USER_AGENT, $apiKey, $baseUrl, $maxRetries, $curlExec));
    }

    /**
     * Send one invoice or credit note and wait until it is sent
     *
     * **It does not wait until the recipient has the invoice.** That can take a while: often less than a minute, but sometimes several minutes. Use a [webhook](https://www.budgetinvoice.com/developers/webhooks) or `getStatus` to hear whether it was delivered.
     *
     * It sends the invoice as `sendInvoice` does, from its `details` or from your own UBL in `xml`, and then requests the status every few seconds, so the API key needs the permission for both.
     *
     * - `sent`: the network accepted the invoice and is delivering it, which can still fail.
     * - `failed`: the invoice was refused. This throws no error, so check the status. `errorMessage` says what went wrong.
     * - `unconfirmed`: the network gave no answer. The invoice may have been sent, so ask the recipient before you send it again.
     * - `sending`: the time was up before it was known. The API goes on with the invoice, so do not send it again with another key. Call this again with the same `idempotencyKey` to wait longer.
     * - `delivered`: the recipient already has it, for example when you repeat a call.
     * - An error with a `submissionId` means that the API already has the invoice, so do not send it again with another key. You get one when the API key does not have the permission to request the status.
     *
     * @param PeppolInvoiceDetailsRequest|PeppolInvoiceRequest $body
     * @param string $idempotencyKey Your own value for this invoice, which makes it safe to call this again.
     * @param float $timeout How long to wait at most, in seconds, from the moment that the API accepted the invoice: a minute by default.
     * @return SendAndWaitResponse
     */
    public function sendAndWait(array $body, string $idempotencyKey, float $timeout = 60): array
    {
        // Mistakes have to show before the invoice is sent.
        if ($idempotencyKey === '') {
            throw new \InvalidArgumentException('idempotencyKey is missing');
        }
        if (!is_finite($timeout)) {
            throw new \InvalidArgumentException('timeout is not a number of seconds');
        }

        $sent = $this->sendInvoice(body: $body, idempotencyKey: $idempotencyKey)['data'];
        $submissionId = $sent['submissionId'];
        $status = $sent['status'];
        $errorMessage = $sent['errorMessage'] ?? null;
        // Changing the time of the computer does not change this clock.
        $now = static fn (): float => hrtime(true) / 1e9;
        $end = $now() + $timeout;
        $pause = self::FIRST_PAUSE_SECONDS;
        while ($status === 'sending' && $now() + $pause < $end) {
            sleep($pause);
            $pause = min($pause + 1, self::LONGEST_PAUSE_SECONDS);
            // The loop repeats, so that the time limit counts for that too.
            $check = new Operations($this->http->once(min($end - $now(), self::LONGEST_CHECK_SECONDS)));
            try {
                /** @var array<string, mixed>|null $data */
                $data = $check->getStatus(submissionId: $submissionId)['data'];
                $status = ($data['sent'] ?? false) ? 'sent' : ($data['status'] ?? $status);
                $errorMessage = $data['errorMessage'] ?? null;
            } catch (ApiError $error) {
                if ($error->status < 500 && $error->status !== 429) {
                    $error->submissionId = $submissionId;
                    throw $error;
                }
                $pause = max($pause, $error->retryAfter ?? 0);
            } catch (\Exception) {
                // Anything else can be over at the next check.
            }
        }
        $data = ['submissionId' => $submissionId, 'status' => $status];
        if ($errorMessage !== null) {
            $data['errorMessage'] = $errorMessage;
        }
        return ['data' => $data];
    }
}
