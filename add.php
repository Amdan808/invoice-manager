<?php
require __DIR__ . '/data.php';
require __DIR__ . '/functions.php';

$pageTitle = 'Add Invoice';
require __DIR__ . '/header.php';
?>
<h1>Add a new invoice</h1>
<p class="count">The form submits using POST to <code>index.php</code>.</p>

<form class="invoice-form" method="post" action="index.php">
  <div class="field">
    <label for="client_name">Client Name</label>
    <input id="client_name" name="client_name" type="text" required>
  </div>

  <div class="field">
    <label for="client_email">Client Email</label>
    <input id="client_email" name="client_email" type="email" required>
  </div>

  <div class="field">
    <label for="invoice_amount">Invoice Amount</label>
    <input id="invoice_amount" name="invoice_amount" type="number" min="1" step="1" required>
  </div>

  <div class="field">
    <label for="invoice_status">Invoice Status</label>
    <select id="invoice_status" name="invoice_status" required>
      <option value="draft">Draft</option>
      <option value="pending">Pending</option>
      <option value="paid">Paid</option>
    </select>
  </div>

  <div class="form-actions">
    <button type="submit" class="btn">Add invoice</button>
    <a class="btn btn-ghost" href="index.php">Cancel</a>
  </div>
</form>

<?php require __DIR__ . '/footer.php'; ?>