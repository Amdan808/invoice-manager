<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';

function validate_invoice(array $data): array
{
    $clean = [
        'client_name' => trim((string) ($data['client_name'] ?? '')),
        'client_email' => trim((string) ($data['client_email'] ?? '')),
        'invoice_amount' => trim((string) ($data['invoice_amount'] ?? '')),
        'invoice_status' => trim((string) ($data['invoice_status'] ?? '')),
    ];

    $errors = [];

    if ($clean['client_name'] === '') {
        $errors['client_name'] = 'Client name is required.';
    } elseif (strlen($clean['client_name']) > 255) {
        $errors['client_name'] = 'Client name cannot be more than 255 characters.';
    } elseif (!preg_match('/^[a-zA-Z ]+$/', $clean['client_name'])) {
        $errors['client_name'] = 'Client name can contain only letters and spaces.';
    }

    if ($clean['client_email'] === '') {
        $errors['client_email'] = 'Client email is required.';
    } elseif (!filter_var($clean['client_email'], FILTER_VALIDATE_EMAIL)) {
        $errors['client_email'] = 'Client email must be a valid email address.';
    }

    if ($clean['invoice_amount'] === '') {
        $errors['invoice_amount'] = 'Invoice amount is required.';
    } elseif (!preg_match('/^\d+$/', $clean['invoice_amount'])) {
        $errors['invoice_amount'] = 'Invoice amount must be an integer.';
    }

    if (!in_array($clean['invoice_status'], VALID_STATUSES, true)) {
        $errors['invoice_status'] = 'Invoice status must be draft, pending, or paid.';
    }

    return [$errors, $clean];
}

function old_value(array $source, string $key, string $default = ''): string
{
    return (string) ($source[$key] ?? $default);
}
