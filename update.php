<?php
declare(strict_types=1);

require_once __DIR__ . '/invoices.php';
require_once __DIR__ . '/validation.php';
require_once __DIR__ . '/documents.php';

$invoiceNumber = trim((string) ($_GET['invoice_number'] ?? $_POST['invoice_number'] ?? ''));
$invoice = $invoiceNumber !== '' ? find_invoice($invoiceNumber) : null;

if (!$invoice) {
    http_response_code(404);
    $pageTitle = 'Invoice Not Found';
    require __DIR__ . '/header.php';
    echo '<section class="panel narrow"><h2>Invoice not found</h2><p>The selected invoice could not be found.</p><p><a href="index.php">Return to invoices</a></p></section>';
    require __DIR__ . '/footer.php';
    exit;
}

$pageTitle = 'Update Invoice ' . $invoiceNumber;
$errors = [];
$values = $invoice;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$errors, $values] = validate_invoice($_POST);

    $documentError = validate_document($_FILES['document'] ?? null);
    if ($documentError !== null) {
        $errors['document'] = $documentError;
    }

    if (!$errors) {
        update_invoice($invoiceNumber, $values);
        save_document($invoiceNumber, $_FILES['document'] ?? null);
        header('Location: index.php?updated=1');
        exit;
    }
}

require __DIR__ . '/header.php';
?>

<section class="panel narrow">
  <h2>Update invoice <?= e($invoiceNumber) ?></h2>
  <p>Changes are saved to the SQLite database.</p>
  <?php
    $action = 'update.php';
    $buttonText = 'Update invoice';
    $hiddenFields = ['invoice_number' => $invoiceNumber];
    $currentDocument = has_document($invoiceNumber) ? $invoiceNumber : '';
    require __DIR__ . '/form.php';
  ?>
</section>

<?php require __DIR__ . '/footer.php'; ?>
