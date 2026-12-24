<?php

declare(strict_types=1);

namespace EasyPeppol;

/**
 * An error that the API answered with.
 *
 * `getMessage()` says what went wrong, in English. `getCode()` is the HTTP status too.
 *
 * @phpstan-import-type ApiErrorCode from Types
 * @phpstan-import-type ApiErrorProblem from Types
 * @phpstan-import-type ApiFieldError from Types
 */
class ApiError extends \RuntimeException
{
    public function __construct(
        string $message,
        /** The HTTP status. */
        public int $status,
        /**
         * What went wrong. The API can add codes: go by `status` for a new one.
         *
         * @var ApiErrorCode|string|null
         */
        public ?string $errorCode = null,
        /**
         * For wrong input: what is wrong with each field.
         *
         * @var list<ApiFieldError>|null
         */
        public ?array $errors = null,
        /** The ID of the request, for your log and for support. */
        public ?string $requestId = null,
        /** With status 429: the number of seconds to wait. */
        public ?int $retryAfter = null,
        /** The submission of the invoice, when the API already has one. */
        public ?string $submissionId = null,
        /**
         * With `invoice_has_problems`: what is wrong in the invoice.
         *
         * @var list<ApiErrorProblem>|null
         */
        public ?array $problems = null,
    ) {
        parent::__construct($message, $status);
    }
}
