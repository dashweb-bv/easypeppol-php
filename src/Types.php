<?php

// Generated; do not edit.

declare(strict_types=1);

namespace EasyPeppol;

/**
 * The types of the API, for PHPStan and Psalm. Use them in your own code with
 * `@phpstan-import-type`, such as `PeppolInvoiceResponse from \EasyPeppol\Types`.
 *
 * @phpstan-type ApiFieldError array{
 *     // The field with the error, as a path from the request body such as `attachments[0].filename`, or the name of a header or path parameter.
 *     // Example: `attachments[0].filename`
 *     field: string,
 *     // What is wrong with it.
 *     // Example: `filename must not contain a path or a line break`
 *     message: string,
 * }
 *
 * @phpstan-type ApiErrorBody array{
 *     // What went wrong, for your code. A code keeps its meaning, but new codes can be added: handle a code that you do not know by the HTTP status.
 *     // Example: `validation_failed`
 *     code: string,
 *     // The same in English, for a person or a log. The text can change, so do not let your code depend on it.
 *     // Example: `xml must be base64 encoded`
 *     message: string,
 *     // The fields with an error, when the input is wrong.
 *     errors?: list<ApiFieldError>,
 *     // The ID of this request, also in the `x-request-id` header of every answer. Send it to support, so that they can find the request.
 *     // Example: `0b8f5d0e-5c0f-4f3e-9d0a-7f0f1f6a2c11`
 *     requestId?: string,
 *     // Deprecated.
 *     // The HTTP status, on some errors only. Use the status of the response.
 *     // Example: `400`
 *     statusCode?: int|float,
 *     // Deprecated.
 *     // The name of the HTTP status, on some errors only. Use `code`.
 *     // Example: `Bad Request`
 *     error?: string,
 * }
 *
 * @phpstan-type PeppolInvoiceConflict array{
 *     // Both mean that nothing was sent, because we already have a submission.
 *     // Example: `duplicate_invoice`
 *     code: 'idempotency_key_reused'|'duplicate_invoice',
 *     // The same in English, for a person or a log. The text can change, so do not let your code depend on it.
 *     // Example: `xml must be base64 encoded`
 *     message: string,
 *     // The fields with an error, when the input is wrong.
 *     errors?: list<ApiFieldError>,
 *     // The ID of this request, also in the `x-request-id` header of every answer. Send it to support, so that they can find the request.
 *     // Example: `0b8f5d0e-5c0f-4f3e-9d0a-7f0f1f6a2c11`
 *     requestId?: string,
 *     // Deprecated.
 *     // The HTTP status, on some errors only. Use the status of the response.
 *     // Example: `400`
 *     statusCode?: int|float,
 *     // Deprecated.
 *     // The name of the HTTP status, on some errors only. Use `code`.
 *     // Example: `Bad Request`
 *     error?: string,
 *     // For `duplicate_invoice`: the earlier submission with this invoice number. Absent when it was sent through bulk sending.
 *     // Example: `6c5f0f5e-2f1d-4c8e-9a55-3e1b2a7d9c01`
 *     submissionId?: string,
 * }
 *
 * @phpstan-type PeppolInvoiceAttachment array{
 *     // The file name that the recipient sees. Its extension must match the file: `.pdf`, `.png`, `.jpg`, `.jpeg`, `.csv`, `.xlsx` or `.ods`.
 *     // Example: `work-order-1001.pdf`
 *     filename: string,
 *     // Base64-encoded content of a PDF, PNG, JPEG, CSV, XLSX or ODS file, the file types of Peppol BIS Billing 3.0. A spreadsheet with macros is refused.
 *     content: string,
 *     // A short description that the recipient sees with the file, such as `Work order`.
 *     // Example: `Work order`
 *     description?: string,
 * }
 *
 * @phpstan-type PeppolInvoiceRequest array{
 *     // Base64-encoded content of a single UBL XML invoice document (ZIP is not supported).
 *     xml: string,
 *     // Optional routing preference. Defaults to `auto` (recommended). With a Test key, the network is always `peppol`.
 *     // Default: `auto`
 *     // Example: `auto`
 *     targetNetwork?: 'auto'|'peppol'|'ksef',
 *     // Optional base64-encoded PDF of the invoice. We add it to the UBL invoice before the files that the XML already has, named after the invoice number, such as `ABCD.0001.pdf`. Leave it out when the XML already holds the invoice PDF.
 *     pdf?: string,
 *     // Optional supporting documents, such as a work order. We add them to the UBL invoice after the files that the XML already has. At most 10 files, and the invoice can hold at most 10 files in all, `pdf` and the files of the XML included; with `pdf`, at most 10 MB together before base64.
 *     attachments?: list<PeppolInvoiceAttachment>,
 * }
 *
 * @phpstan-type PeppolInvoiceCustomer array{
 *     // The name of the company.
 *     // Example: `Klant A`
 *     name: string,
 *     // The street and house number.
 *     // Example: `Klantweg 10`
 *     street: string,
 *     // The postal code. Required from a company in the Netherlands to a customer in the Netherlands.
 *     // Example: `3511 AA`
 *     zip?: string|null,
 *     // The city.
 *     // Example: `Utrecht`
 *     city: string,
 *     // The country as an ISO 3166-1 alpha-2 code.
 *     // Example: `NL`
 *     country: string,
 *     // The company registration number: a KVK number or OIN in the Netherlands, an enterprise number in Belgium.
 *     // Example: `87654321`
 *     companyNumber?: string|null,
 *     // The VAT number, with its country code. Required with `zeroVatReason` `reverse_charge` or `intra_community`.
 *     // Example: `NL000923456B26`
 *     vatNumber?: string|null,
 *     // The Peppol ID that the invoice goes to, as the scheme and the number. Left out, it is the one that `companyNumber` or `vatNumber` stands for, such as `0106:87654321` for KVK number 87654321.
 *     // Example: `0106:87654321`
 *     peppolId?: string|null,
 * }
 *
 * @phpstan-type PeppolInvoiceLine array{
 *     // What the line is for. The first row is the name of the item, the rows below it are its description.
 *     // Example: `Advies`
 *     description: string,
 *     // The quantity. Left out, it is 1.
 *     // Example: `2`
 *     quantity?: int|float,
 *     // UN/ECE code of the unit, such as `HUR` for an hour, or null for no unit
 *     // Example: `HUR`
 *     unit?: 'HUR'|'DAY'|'WEE'|'MON'|'ANN'|'H87'|'KMT'|'MTR'|'MTK'|'MTQ'|'KGM'|'LTR'|null,
 *     // The price of one unit in euros, before the discount of the line. Negative on a line that takes an amount off, such as a deposit that you invoiced before.
 *     // Example: `50`
 *     unitPrice: int|float,
 *     // The VAT rate, as a percentage. With 0, `zeroVatReason` says why.
 *     // Example: `21`
 *     vatRate: int|float,
 *     // A discount on this line, as a percentage.
 *     // Example: `10`
 *     discountPercent?: int|float|null,
 *     // A discount on this line, as an amount instead of a percentage. It includes VAT when the prices do.
 *     // Example: `25`
 *     discountAmount?: int|float|null,
 * }
 *
 * @phpstan-type PeppolInvoiceDetails array{
 *     // Whether it is an invoice or a credit note. Give all amounts of a credit note as positive amounts.
 *     // Default: `invoice`
 *     // Example: `invoice`
 *     type?: 'invoice'|'credit_note',
 *     // The number of the invoice or credit note. With a Live key you send each number once.
 *     // Example: `ABCD.0001`
 *     number: string,
 *     // The invoice date.
 *     // Example: `2027-01-15`
 *     issueDate: string,
 *     // The day on which it has to be paid. Required when there is an amount to pay, unless you collect it with `payment` `direct_debit`.
 *     // Example: `2027-01-29`
 *     dueDate?: string|null,
 *     // The day on which you delivered. Required with `zeroVatReason` `intra_community`.
 *     // Example: `2027-01-14`
 *     deliveryDate?: string|null,
 *     // The order number or other reference of the customer. Peppol asks for one, so without it the customer gets the number of the invoice as the reference. Required for a Dutch government body, whose Peppol ID starts with `0190:`.
 *     // Example: `PO-1`
 *     reference?: string|null,
 *     // The number of the invoice that a credit note is about. Required on a credit note, and only there.
 *     // Example: `ABCD.0001`
 *     creditedInvoice?: string|null,
 *     // The company that gets the invoice.
 *     customer: PeppolInvoiceCustomer,
 *     // The lines of the invoice. We calculate the totals and VAT.
 *     lines: list<PeppolInvoiceLine>,
 *     // Whether the prices and discount amounts include VAT. Left out, they do not.
 *     // Example: `false`
 *     pricesIncludeVat?: bool,
 *     // A discount on the whole invoice, as a percentage.
 *     // Example: `10`
 *     discountPercent?: int|float|null,
 *     // A discount on the whole invoice, as an amount instead of a percentage. It includes VAT when the prices do.
 *     // Example: `25`
 *     discountAmount?: int|float|null,
 *     // Why the lines with `vatRate` 0 have no VAT. Required when there is such a line. `reverse_charge`: the customer pays the VAT. `intra_community`: goods to a company in another EU country. `export`: goods to a country outside the EU. `exempt`: what you sell is exempt, or your company uses a small business scheme. `zero_rate`: the rate is 0%.
 *     // Example: `reverse_charge`
 *     zeroVatReason?: 'reverse_charge'|'intra_community'|'export'|'exempt'|'zero_rate',
 *     // The sentence on the invoice that says why there is no VAT, such as the article of the law. Left out, we use the usual one for `zeroVatReason`. Not with `zero_rate`, which has none.
 *     // Example: `Btw verlegd`
 *     zeroVatText?: string|null,
 *     // How the customer pays: by `transfer` to your `iban`, or by `direct_debit`, when you collect it.
 *     // Default: `transfer`
 *     // Example: `transfer`
 *     payment?: 'transfer'|'direct_debit',
 *     // The IBAN that the customer pays to. Required for a company in the Netherlands when there is an amount to transfer.
 *     // Example: `NL91ABNA0417164300`
 *     iban?: string|null,
 *     // What the customer has to mention with the payment, such as a Belgian structured communication. Left out, it is the number of the invoice. It goes with your `iban`, so not with a direct debit.
 *     // Example: `+++090/9337/55493+++`
 *     paymentReference?: string|null,
 *     // What the customer already paid, including VAT. Only on an invoice.
 *     // Example: `25`
 *     paid?: int|float|null,
 *     // A text for the customer on the invoice.
 *     // Example: `Bedankt voor uw opdracht.`
 *     note?: string|null,
 *     // The language of the PDF that we make and of the standard texts. Left out, it is Dutch for a customer in the Netherlands or Belgium and English for any other.
 *     // Example: `nl`
 *     language?: 'nl'|'en',
 * }
 *
 * @phpstan-type PeppolInvoiceDetailsRequest array{
 *     // The invoice or credit note, instead of a UBL file in `xml`. We make the UBL. The sender is the company of the API key, with the details from the settings of the app.
 *     details: PeppolInvoiceDetails,
 *     // Optional base64-encoded PDF of the invoice for the recipient. Left out, we make one from `details`.
 *     pdf?: string,
 *     // Optional supporting documents, such as a work order. At most 9 files, as the PDF of the invoice is one of the 10 that an invoice can hold; with the PDF, at most 10 MB together before base64.
 *     attachments?: list<PeppolInvoiceAttachment>,
 * }
 *
 * @phpstan-type PeppolInvoiceResponseData array{
 *     // Server-generated submission identifier
 *     // Example: `bd9f47f3-7bc4-4760-a1dc-8c33df6496f3`
 *     submissionId: string,
 *     // Whether the invoice was accepted for sending. `false` only for a repeated request of which the submission is `failed` or `unconfirmed`
 *     // Example: `true`
 *     success: bool,
 *     // Always `sending` for a new submission. A repeated request with the same `Idempotency-Key` returns the current status of the original submission
 *     // Example: `sending`
 *     status: 'sending'|'delivered'|'failed'|'unconfirmed',
 *     // Present when status is `failed` or `unconfirmed`; contains a user-facing reason
 *     errorMessage?: string,
 * }
 *
 * @phpstan-type PeppolInvoiceResponse array{
 *     data: PeppolInvoiceResponseData,
 * }
 *
 * @phpstan-type ReadInvoiceParty array{
 *     // The name of the company.
 *     // Example: `Klant A`
 *     name: string,
 *     // The street and house number.
 *     // Example: `Parklaan 45`
 *     street: string,
 *     // The postal code.
 *     // Example: `3561 LM`
 *     zip: string,
 *     // The city.
 *     // Example: `Utrecht`
 *     city: string,
 *     // The country as an ISO 3166-1 alpha-2 code, or empty when unknown.
 *     // Example: `NL`
 *     country: string,
 *     // The VAT number, with its country code.
 *     // Example: `NL000923456B26`
 *     vatNumber: string,
 *     // The company registration number, such as a KVK number or a Belgian enterprise number.
 *     // Example: `00844444`
 *     companyNumber: string,
 *     // The Peppol ID, as the scheme and the number. Empty when unknown.
 *     // Example: `0106:00844444`
 *     peppolId: string,
 * }
 *
 * @phpstan-type ReadInvoiceLine array{
 *     // What the line is for.
 *     // Example: `Advies`
 *     description: string,
 *     // The quantity.
 *     // Example: `2`
 *     quantity: int|float|null,
 *     // The unit, as the PDF shows it.
 *     // Example: `uur`
 *     unit: string,
 *     // The price of one unit, before the discount of the line.
 *     // Example: `50`
 *     unitPrice: int|float|null,
 *     // The discount on this line, as a percentage.
 *     // Example: `null`
 *     discountPercent: int|float|null,
 *     // The VAT rate, as a percentage.
 *     // Example: `21`
 *     vatRate: int|float|null,
 *     // The amount of the line, after its discount.
 *     // Example: `100`
 *     amount: int|float|null,
 * }
 *
 * @phpstan-type ReadInvoiceVat array{
 *     // The VAT rate, as a percentage.
 *     // Example: `21`
 *     rate: int|float|null,
 *     // The amount that this VAT is calculated on.
 *     // Example: `100`
 *     base: int|float|null,
 *     // The VAT.
 *     // Example: `21`
 *     amount: int|float|null,
 * }
 *
 * @phpstan-type ReadInvoice array{
 *     // Whether it is an invoice or a credit note. All amounts of a credit note are positive.
 *     // Example: `invoice`
 *     type: 'invoice'|'credit_note',
 *     // The invoice number.
 *     // Example: `ABCD.0001`
 *     number: string,
 *     // The invoice date. As YYYY-MM-DD, or empty when unknown.
 *     // Example: `2027-01-15`
 *     issueDate: string,
 *     // The day on which it has to be paid. As YYYY-MM-DD, or empty when unknown.
 *     // Example: `2027-01-29`
 *     dueDate: string,
 *     // The currency as an ISO 4217 code. Only `EUR` can be sent.
 *     // Example: `EUR`
 *     currency: string,
 *     // The reference or order number of the customer, which Dutch government bodies need.
 *     // Example: `PO-77`
 *     reference: string,
 *     // On a credit note, the number of the invoice that it credits.
 *     creditedInvoice: string,
 *     // The company that sends the invoice, which has to be your own. It cannot be changed: we use the details of your account.
 *     supplier: ReadInvoiceParty,
 *     // The customer. The invoice goes to its `peppolId`.
 *     customer: ReadInvoiceParty,
 *     // Whether the prices of the lines include VAT.
 *     // Example: `false`
 *     pricesIncludeVat: bool,
 *     // The lines of the invoice.
 *     lines: list<ReadInvoiceLine>,
 *     // A discount on the whole invoice, as a percentage.
 *     // Example: `null`
 *     discountPercent: int|float|null,
 *     // A discount on the whole invoice, as an amount.
 *     // Example: `null`
 *     discountAmount: int|float|null,
 *     // The VAT for each rate, as the PDF shows it.
 *     vat: list<ReadInvoiceVat>,
 *     // The total without VAT, as the PDF shows it.
 *     // Example: `100`
 *     totalExclVat: int|float|null,
 *     // The VAT, as the PDF shows it.
 *     // Example: `21`
 *     totalVat: int|float|null,
 *     // The total with VAT, as the PDF shows it. We compare the lines with it.
 *     // Example: `121`
 *     totalInclVat: int|float|null,
 *     // What the customer already paid.
 *     // Example: `null`
 *     paid: int|float|null,
 *     // What the customer still has to pay, as the PDF shows it.
 *     // Example: `null`
 *     amountDue: int|float|null,
 *     // Why a line has no VAT, or `none`. `intra_community` and `export` cannot be sent from a PDF yet.
 *     // Example: `none`
 *     zeroVatReason: 'none'|'reverse_charge'|'intra_community'|'export'|'exempt'|'zero_rate',
 *     // The sentence on the PDF that says why there is no VAT.
 *     zeroVatText: string,
 *     // How the customer pays.
 *     // Example: `transfer`
 *     payment: 'transfer'|'direct_debit',
 *     // The IBAN that the customer pays to.
 *     // Example: `NL91ABNA0417164300`
 *     iban: string,
 *     // The payment reference. Without one, we use the invoice number.
 *     paymentReference: string,
 * }
 *
 * @phpstan-type PeppolPdfTotals array{
 *     // The total without VAT.
 *     // Example: `100`
 *     exclVat: int|float,
 *     // The VAT.
 *     // Example: `21`
 *     vat: int|float,
 *     // The total with VAT.
 *     // Example: `121`
 *     inclVat: int|float,
 *     // What the customer still has to pay.
 *     // Example: `121`
 *     amountDue: int|float,
 * }
 *
 * @phpstan-type PeppolPdfProblem array{
 *     // What is wrong, for your code. New codes can be added: handle a code that you do not know by `blocking`.
 *     // Example: `recipient_missing`
 *     code: 'number'|'issue_date'|'issue_date_unusual'|'due_date'|'due_before_issue'|'currency'|'supplier_name'|'supplier_country'|'supplier_vat_number'|'customer_name'|'customer_country'|'customer_vat_number'|'customer_vat_number_invalid'|'customer_company_number_invalid'|'lines'|'line_description'|'line_incomplete'|'line_amount'|'total_missing'|'total_excl_vat'|'vat'|'total'|'total_rounding'|'amount_due'|'credit_note_negative'|'zero_vat_reason'|'zero_vat_unsupported'|'iban'|'payment_reference'|'supplier_other'|'supplier_number'|'supplier_details'|'recipient_missing'|'recipient_unconfirmed'|'reference'|'customer_address'|'customer_company_number'|'payment'|'number_twice'|'number_already_sent',
 *     // Where to solve it, as a path such as `invoice.lines[0].amount`.
 *     // Example: `invoice.customer.peppolId`
 *     field: string,
 *     // The same in English, for a person. The text can change.
 *     // Example: `The Peppol ID of the customer is unknown.`
 *     message: string,
 *     // `true` when the invoice cannot be sent before you solve it, `false` when you only have to look at it.
 *     // Example: `true`
 *     blocking: bool,
 * }
 *
 * @phpstan-type PeppolPdfReview array{
 *     // The invoice as we read it. Change what is wrong and send it back when you approve.
 *     invoice: ReadInvoice,
 *     // What we calculated from the lines, in euros, and what goes to Peppol. Positive on a credit note too.
 *     totals: PeppolPdfTotals,
 *     // What we found when we checked the invoice.
 *     problems: list<PeppolPdfProblem>,
 *     // Whether you can approve the invoice as it is.
 *     // Example: `true`
 *     canApprove: bool,
 *     // Until when you can approve it. After that it is `failed`.
 *     // Example: `2027-01-22T09:30:00.000Z`
 *     expiresAt: string,
 * }
 *
 * @phpstan-type PeppolInvoiceStatusResponseData array{
 *     // Server-generated submission identifier
 *     // Example: `bd9f47f3-7bc4-4760-a1dc-8c33df6496f3`
 *     submissionId: string,
 *     // `sending`: queued or on its way. `delivered`: the recipient has it. `failed`: not delivered. `unconfirmed`: it may have been delivered, but the network gave no answer or did not confirm it within an hour; it is not sent again automatically. Only for an invoice that you sent as a PDF: `reading`, while we read it, and `awaiting_approval`, while it waits for your approval
 *     // Example: `delivered`
 *     status: 'reading'|'awaiting_approval'|'sending'|'delivered'|'failed'|'unconfirmed',
 *     // Only while the status is `sending`: whether the invoice was sent. `true`: the network accepted it and is delivering it, which can still fail. `false`: the network has not confirmed that yet
 *     // Example: `true`
 *     sent?: bool,
 *     // Present when status is `failed` or `unconfirmed`; contains a user-facing reason
 *     errorMessage?: string,
 *     // The invoice that we read from the PDF. Only while the status is `awaiting_approval`
 *     review?: PeppolPdfReview,
 *     // When the submission was accepted
 *     // Example: `2026-01-15T09:30:00.000Z`
 *     createdAt: string,
 *     // When the submission last changed
 *     // Example: `2026-01-15T09:30:12.000Z`
 *     updatedAt: string,
 * }
 *
 * @phpstan-type PeppolInvoiceStatusResponse array{
 *     data: PeppolInvoiceStatusResponseData,
 * }
 *
 * @phpstan-type PeppolPdfInvoiceResponseData array{
 *     // Server-generated submission identifier
 *     // Example: `bd9f47f3-7bc4-4760-a1dc-8c33df6496f3`
 *     submissionId: string,
 *     // Whether the invoice was accepted for sending. `false` only for a repeated request of which the submission is `failed` or `unconfirmed`
 *     // Example: `true`
 *     success: bool,
 *     // Present when status is `failed` or `unconfirmed`; contains a user-facing reason
 *     errorMessage?: string,
 *     // `reading` for a new PDF and `sending` for one that you approved. A repeated request with the same `Idempotency-Key` returns the current status of the original submission
 *     // Example: `reading`
 *     status: 'reading'|'awaiting_approval'|'sending'|'delivered'|'failed'|'unconfirmed',
 * }
 *
 * @phpstan-type PeppolPdfInvoiceResponse array{
 *     data: PeppolPdfInvoiceResponseData,
 * }
 *
 * @phpstan-type PeppolPdfInvoiceRequest array{
 *     // Base64-encoded PDF of one invoice or credit note, at most 5 MB before base64 and 20 pages. The recipient gets it with the invoice.
 *     pdf: string,
 *     // The file name that the recipient sees, which ends in `.pdf`. Without it we make one up.
 *     // Example: `ABCD.0001.pdf`
 *     filename?: string,
 *     // Whether to send the invoice as soon as we read it, without your approval. We still do that only when our checks find nothing at all. Otherwise the invoice waits for your approval, as it does by default.
 *     // Default: `false`
 *     // Example: `false`
 *     sendImmediately?: bool,
 * }
 *
 * @phpstan-type PeppolPdfInvoiceConflict array{
 *     // Both mean that this request sent nothing.
 *     // Example: `not_awaiting_approval`
 *     code: 'not_awaiting_approval'|'duplicate_invoice',
 *     // The same in English, for a person or a log. The text can change, so do not let your code depend on it.
 *     // Example: `xml must be base64 encoded`
 *     message: string,
 *     // The fields with an error, when the input is wrong.
 *     errors?: list<ApiFieldError>,
 *     // The ID of this request, also in the `x-request-id` header of every answer. Send it to support, so that they can find the request.
 *     // Example: `0b8f5d0e-5c0f-4f3e-9d0a-7f0f1f6a2c11`
 *     requestId?: string,
 *     // Deprecated.
 *     // The HTTP status, on some errors only. Use the status of the response.
 *     // Example: `400`
 *     statusCode?: int|float,
 *     // Deprecated.
 *     // The name of the HTTP status, on some errors only. Use `code`.
 *     // Example: `Bad Request`
 *     error?: string,
 *     // For `duplicate_invoice`: the earlier submission with this invoice number. Absent when it was sent through bulk sending.
 *     // Example: `6c5f0f5e-2f1d-4c8e-9a55-3e1b2a7d9c01`
 *     submissionId?: string,
 * }
 *
 * @phpstan-type PeppolPdfInvoiceProblems array{
 *     // What went wrong, for your code. A code keeps its meaning, but new codes can be added: handle a code that you do not know by the HTTP status.
 *     // Example: `validation_failed`
 *     code: string,
 *     // The same in English, for a person or a log. The text can change, so do not let your code depend on it.
 *     // Example: `xml must be base64 encoded`
 *     message: string,
 *     // The fields with an error, when the input is wrong.
 *     errors?: list<ApiFieldError>,
 *     // The ID of this request, also in the `x-request-id` header of every answer. Send it to support, so that they can find the request.
 *     // Example: `0b8f5d0e-5c0f-4f3e-9d0a-7f0f1f6a2c11`
 *     requestId?: string,
 *     // Deprecated.
 *     // The HTTP status, on some errors only. Use the status of the response.
 *     // Example: `400`
 *     statusCode?: int|float,
 *     // Deprecated.
 *     // The name of the HTTP status, on some errors only. Use `code`.
 *     // Example: `Bad Request`
 *     error?: string,
 *     // For `invoice_has_problems`: everything that we found in the invoice, as in `review.problems`.
 *     problems?: list<PeppolPdfProblem>,
 * }
 *
 * @phpstan-type PeppolPdfInvoiceApproval array{
 *     // The whole invoice as it has to be, when we read something wrong: `review.invoice` with your corrections. Without it, the invoice goes out as we read it. The sender, `supplier`, cannot be changed: what you send there is ignored.
 *     invoice?: ReadInvoice,
 * }
 *
 * @phpstan-type PeppolReceivedDocumentSupplier array{
 *     // Example: `Leverancier A`
 *     name: string|null,
 *     // Example: `NL123456789B01`
 *     vatNumber: string|null,
 *     // The registration number of the company, such as a KVK number.
 *     // Example: `12345678`
 *     companyNumber: string|null,
 * }
 *
 * @phpstan-type PeppolReceivedDocumentUbl array{
 *     // Downloads the file, without an API key.
 *     // Example: `https://api.example.com/v1/peppol/received-documents/q3Vb0y6mS1d8Jt5L/ubl`
 *     url: string,
 *     // Example: `application/xml`
 *     contentType: string,
 * }
 *
 * @phpstan-type PeppolReceivedDocumentPdf array{
 *     // Downloads the file, without an API key.
 *     // Example: `https://api.example.com/v1/peppol/received-documents/q3Vb0y6mS1d8Jt5L/pdf`
 *     url: string,
 *     // Example: `application/pdf`
 *     contentType: string,
 *     // `supplier` for the PDF that came with the document, `generated` for one that we made of it.
 *     // Example: `generated`
 *     source: 'supplier'|'generated',
 * }
 *
 * @phpstan-type PeppolReceivedDocumentFiles array{
 *     // The UBL file as the supplier sent it.
 *     ubl: PeppolReceivedDocumentUbl,
 *     // The document as a PDF.
 *     pdf: PeppolReceivedDocumentPdf,
 *     // Until when the links work, and until when you can get the document.
 *     // Example: `2027-02-14T09:42:11.202Z`
 *     expiresAt: string,
 * }
 *
 * @phpstan-type PeppolReceivedDocument array{
 *     // The ID of the document, a UUID.
 *     // Example: `6f1c2b1e-3a52-4c55-9f6d-2a7f0c9e8b10`
 *     documentId: string,
 *     // Example: `invoice`
 *     type: 'invoice'|'credit_note',
 *     // The number that the supplier gave it.
 *     // Example: `ABCD.0001`
 *     number: string|null,
 *     // When we received it.
 *     // Example: `2027-01-15T09:42:11.202Z`
 *     receivedAt: string,
 *     // The date on the document.
 *     // Example: `2027-01-15`
 *     issueDate: string|null,
 *     // Until when it can be paid.
 *     // Example: `2027-02-14`
 *     dueDate: string|null,
 *     // The currency of `total`.
 *     // Example: `EUR`
 *     currency: string|null,
 *     // The total with VAT. The total of a credit note is positive too: `type` tells which it is.
 *     // Example: `121`
 *     total: int|float|null,
 *     // Who sent it.
 *     supplier: PeppolReceivedDocumentSupplier,
 *     // The document itself.
 *     files: PeppolReceivedDocumentFiles,
 * }
 *
 * @phpstan-type PeppolReceivedDocumentResponse array{
 *     data: PeppolReceivedDocument,
 * }
 *
 * @phpstan-type PeppolReceivedDocumentListItem array{
 *     // The ID of the document, a UUID.
 *     // Example: `6f1c2b1e-3a52-4c55-9f6d-2a7f0c9e8b10`
 *     documentId: string,
 *     // Example: `invoice`
 *     type: 'invoice'|'credit_note',
 *     // The number that the supplier gave it.
 *     // Example: `ABCD.0001`
 *     number: string|null,
 *     // When we received it.
 *     // Example: `2027-01-15T09:42:11.202Z`
 *     receivedAt: string,
 *     // When your software first got this document with an API key; null when it did not.
 *     // Example: `null`
 *     fetchedAt: string|null,
 * }
 *
 * @phpstan-type PeppolReceivedDocumentsResponse array{
 *     // The documents, the last one first.
 *     data: list<PeppolReceivedDocumentListItem>,
 *     // Send this as `cursor` to get the next page; null on the last page.
 *     // Example: `null`
 *     nextCursor: string|null,
 * }
 *
 * @phpstan-type SampleInvoice array{
 *     // Example: `ABCD.0001`
 *     number: string,
 *     // Example: `paid`
 *     status: string,
 * }
 *
 * @phpstan-type SampleInvoicesResponse array{
 *     data: list<SampleInvoice>,
 * }
 *
 * Every code that the documentation has. The API can add more.
 *
 * @phpstan-type ApiErrorCode 'account_suspended'|'api_access_required'|'attachments_not_supported_on_ksef'|'attachments_too_large'|'balance_blocked'|'company_details_incomplete'|'company_not_found'|'country_not_found'|'duplicate_attachment'|'duplicate_invoice'|'enterprise_required'|'idempotency_key_reused'|'insufficient_balance'|'insufficient_permission'|'internal_error'|'invalid_api_key'|'invalid_attachment_filename'|'invalid_base64_file'|'invalid_base64_xml'|'invalid_cursor'|'invalid_idempotency_key'|'invalid_json'|'invalid_pdf'|'invalid_ubl_xml'|'invoice_has_problems'|'missing_recipient'|'missing_test_recipient'|'multipart_not_supported'|'no_legal_entity'|'no_production_legal_entity'|'not_awaiting_approval'|'payload_too_large'|'pdf_encrypted'|'pdf_too_large'|'pdf_too_many_pages'|'peppol_ownership_required'|'peppol_registration_mismatch'|'peppol_sending_not_enabled'|'rate_limit_exceeded'|'received_document_not_found'|'signed_ubl_not_supported'|'single_xml_only'|'submission_not_found'|'submission_not_saved'|'supplier_mismatch'|'test_key_required'|'too_many_attachments'|'too_many_open_pdfs'|'unsupported_attachment_type'|'unsupported_media_type'|'usage_invoice_unpaid'|'validation_failed'
 *
 * @phpstan-type ApiErrorProblem PeppolPdfProblem
 */
interface Types
{
}
