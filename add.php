<?php
declare(strict_types=1);

require_once __DIR__ . '/invoices.php';
require_once __DIR__ . '/validation.php';

$pageTitle = 'Add Invoice';
$errors = [];
$values = [
    'client_name' => '',
    'client_email' => '',
    'invoice_amount' => '',
    'invoice_status' => 'draft',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$errors, $values] = validate_invoice($_POST);

    if (!$errors) {
        create_invoice($values);
        header('Location: index.php?created=1');
        exit;
    }
}

require __DIR__ . '/header.php';
?>

<section class="panel narrow">
  <h2>Add a new invoice</h2>
  <p>Complete all fields. The invoice number will be generated automatically.</p>
  <?php
    $action = 'add.php';
    $buttonText = 'Create invoice';
    require __DIR__ . '/form.php';
  ?>
</section>

<?php require __DIR__ . '/footer.php'; ?>

