<?php
declare(strict_types=1);

require_once __DIR__ . '/invoices.php';

$status = current_status();
$invoices = all_invoices($status);
$pageTitle = $status ? ucfirst($status) . ' Invoices' : 'Invoice Manager';

require __DIR__ . '/header.php';
?>

<section class="panel">
  <div class="panel-header">
    <div>
      <h2><?= $status ? e(ucfirst($status) . ' invoices') : 'All invoices' ?></h2>
      <p><?= count($invoices) ?> invoice<?= count($invoices) === 1 ? '' : 's' ?> found.</p>
    </div>
    <a class="primary" href="add.php">Add a new invoice</a>
  </div>

  <?php if (isset($_GET['created'])): ?>
    <p class="notice success">Invoice created successfully.</p>
  <?php elseif (isset($_GET['updated'])): ?>
    <p class="notice success">Invoice updated successfully.</p>
  <?php elseif (isset($_GET['deleted'])): ?>
    <p class="notice success">Invoice deleted successfully.</p>
  <?php endif; ?>

  <?php if (!$invoices): ?>
    <p class="empty">No invoices match this filter.</p>
  <?php else: ?>
    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>Invoice #</th>
            <th>Client</th>
            <th>Email</th>
            <th>Amount</th>
            <th>Status</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($invoices as $invoice): ?>
            <tr>
              <td><strong><?= e($invoice['invoice_number']) ?></strong></td>
              <td><?= e($invoice['client_name']) ?></td>
              <td><a href="mailto:<?= e($invoice['client_email']) ?>"><?= e($invoice['client_email']) ?></a></td>
              <td><?= e(money((int) $invoice['invoice_amount'])) ?></td>
              <td><span class="status <?= e($invoice['invoice_status']) ?>"><?= e($invoice['invoice_status']) ?></span></td>
              <td class="actions">
                <a href="update.php?invoice_number=<?= urlencode($invoice['invoice_number']) ?>">Edit</a>
                <form method="post" action="delete.php" onsubmit="return confirm('Delete invoice <?= e($invoice['invoice_number']) ?>?');">
                  <input type="hidden" name="invoice_number" value="<?= e($invoice['invoice_number']) ?>">
                  <button class="danger" type="submit">Delete</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</section>

<?php require __DIR__ . '/footer.php'; ?>

