<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';

function all_invoices(?string $status = null): array
{
    if ($status !== null) {
        $statement = db()->prepare('SELECT * FROM invoices WHERE invoice_status = :status ORDER BY created_at DESC, invoice_number ASC');
        $statement->execute(['status' => $status]);
        return $statement->fetchAll();
    }

    $statement = db()->query('SELECT * FROM invoices ORDER BY created_at DESC, invoice_number ASC');
    return $statement->fetchAll();
}

function find_invoice(string $invoiceNumber): ?array
{
    $statement = db()->prepare('SELECT * FROM invoices WHERE invoice_number = :invoice_number');
    $statement->execute(['invoice_number' => $invoiceNumber]);
    $invoice = $statement->fetch();

    return $invoice ?: null;
}

function create_invoice(array $invoice): void
{
    $statement = db()->prepare(
        'INSERT INTO invoices (invoice_number, client_name, client_email, invoice_amount, invoice_status, created_at, updated_at)
         VALUES (:invoice_number, :client_name, :client_email, :invoice_amount, :invoice_status, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP)'
    );

    $statement->execute([
        'invoice_number' => generate_invoice_number(),
        'client_name' => $invoice['client_name'],
        'client_email' => $invoice['client_email'],
        'invoice_amount' => (int) $invoice['invoice_amount'],
        'invoice_status' => $invoice['invoice_status'],
    ]);
}

function update_invoice(string $invoiceNumber, array $invoice): void
{
    $statement = db()->prepare(
        'UPDATE invoices
            SET client_name = :client_name,
                client_email = :client_email,
                invoice_amount = :invoice_amount,
                invoice_status = :invoice_status,
                updated_at = CURRENT_TIMESTAMP
          WHERE invoice_number = :invoice_number'
    );

    $statement->execute([
        'invoice_number' => $invoiceNumber,
        'client_name' => $invoice['client_name'],
        'client_email' => $invoice['client_email'],
        'invoice_amount' => (int) $invoice['invoice_amount'],
        'invoice_status' => $invoice['invoice_status'],
    ]);
}

function delete_invoice(string $invoiceNumber): void
{
    $statement = db()->prepare('DELETE FROM invoices WHERE invoice_number = :invoice_number');
    $statement->execute(['invoice_number' => $invoiceNumber]);
}

function generate_invoice_number(int $length = 5): string
{
    do {
        $letters = range('A', 'Z');
        $number = '';

        for ($i = 0; $i < $length; $i++) {
            $number .= $letters[random_int(0, count($letters) - 1)];
        }
    } while (find_invoice($number) !== null);

    return $number;
}

