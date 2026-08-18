<?php
session_start();

require __DIR__ . '/data.php';
require __DIR__ . '/functions.php';

// Seed the session with the template invoices on first visit, then keep any
// invoices added through the add form so they persist across the session.
if (!isset($_SESSION['invoices'])) {
    $_SESSION['invoices'] = $invoices;
}

// Handle the add form: it POSTs to index.php per the requirements.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $newInvoice = [
        'number' => getInvoiceNumber(),
        'client' => trim((string) ($_POST['client_name'] ?? '')),
        'email'  => trim((string) ($_POST['client_email'] ?? '')),
        'amount' => (int) ($_POST['invoice_amount'] ?? 0),
        'status' => in_array($_POST['invoice_status'] ?? '', ['draft', 'pending', 'paid'], true)
            ? $_POST['invoice_status']
            : 'draft',
    ];

    $_SESSION['invoices'][] = $newInvoice;
    // Redirect after POST so a refresh does not add the invoice twice.
    header('Location: index.php');
    exit;
}

$status = $_GET['status'] ?? 'all';
$allInvoices = $_SESSION['invoices'];

if (in_array($status, ['draft', 'pending', 'paid'], true)) {
    $allInvoices = array_filter($allInvoices, static fn ($invoice) => $invoice['status'] === $status);
}

$pageTitle = $status === 'all' ? 'All Invoices' : ucfirst($status) . ' Invoices';
require __DIR__ . '/header.php';
?>
<h1><?= htmlspecialchars($pageTitle) ?></h1>
<p class="count"><?= count($allInvoices) ?> invoice<?= count($allInvoices) === 1 ? '' : 's' ?><?= $status !== 'all' ? ' (' . htmlspecialchars($status) . ')' : '' ?></p>
<p><a class="btn" href="add.php">+ Add a new invoice</a></p>

<table>
  <thead>
    <tr>
      <th>Invoice #</th>
      <th>Client</th>
      <th>Email</th>
      <th>Amount</th>
      <th>Status</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($allInvoices as $invoice): ?>
      <tr>
        <td><?= htmlspecialchars($invoice['number']) ?></td>
        <td><?= htmlspecialchars($invoice['client']) ?></td>
        <td><a href="mailto:<?= htmlspecialchars($invoice['email']) ?>"><?= htmlspecialchars($invoice['email']) ?></a></td>
        <td>$<?= number_format((int) $invoice['amount']) ?></td>
        <td><span class="status <?= htmlspecialchars($invoice['status']) ?>"><?= htmlspecialchars($invoice['status']) ?></span></td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>

<?php require __DIR__ . '/footer.php'; ?>