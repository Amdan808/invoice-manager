<?php
require __DIR__ . '/data.php';

$status = 'pending';
$invoices = array_filter($invoices, static fn ($invoice) => $invoice['status'] === $status);

$pageTitle = 'Pending Invoices';
require __DIR__ . '/header.php';
?>
<h1>Pending Invoices</h1>
<p class="count"><?= count($invoices) ?> invoice<?= count($invoices) === 1 ? '' : 's' ?></p>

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
    <?php foreach ($invoices as $invoice): ?>
      <tr>
        <td><?= htmlspecialchars($invoice['number']) ?></td>
        <td><?= htmlspecialchars($invoice['client']) ?></td>
        <td><a href="mailto:<?= htmlspecialchars($invoice['email']) ?>"><?= htmlspecialchars($invoice['email']) ?></a></td>
        <td>$<?= number_format($invoice['amount']) ?></td>
        <td><span class="status <?= htmlspecialchars($invoice['status']) ?>"><?= htmlspecialchars($invoice['status']) ?></span></td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>

<?php require __DIR__ . '/footer.php'; ?>