<?php
declare(strict_types=1);

require_once __DIR__ . '/invoices.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method not allowed');
}

$invoiceNumber = trim((string) ($_POST['invoice_number'] ?? ''));

if ($invoiceNumber !== '') {
    delete_invoice($invoiceNumber);
}

header('Location: index.php?deleted=1');
exit;

