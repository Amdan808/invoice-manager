<?php
require_once __DIR__ . '/validation.php';

$errors = $errors ?? [];
$values = $values ?? [];
$action = $action ?? '';
$buttonText = $buttonText ?? 'Save invoice';
$hiddenFields = $hiddenFields ?? [];
$currentDocument = $currentDocument ?? '';
?>

<form class="invoice-form" method="post" action="<?= e($action) ?>" enctype="multipart/form-data" novalidate>
  <?php foreach ($hiddenFields as $name => $value): ?>
    <input type="hidden" name="<?= e($name) ?>" value="<?= e((string) $value) ?>">
  <?php endforeach; ?>

  <div class="field">
    <label for="client_name">Client Name</label>
    <input id="client_name" name="client_name" value="<?= e(old_value($values, 'client_name')) ?>" maxlength="255" required>
    <?php if (isset($errors['client_name'])): ?><p class="error"><?= e($errors['client_name']) ?></p><?php endif; ?>
  </div>

  <div class="field">
    <label for="client_email">Client Email</label>
    <input id="client_email" name="client_email" type="email" value="<?= e(old_value($values, 'client_email')) ?>" required>
    <?php if (isset($errors['client_email'])): ?><p class="error"><?= e($errors['client_email']) ?></p><?php endif; ?>
  </div>

  <div class="field">
    <label for="invoice_amount">Invoice Amount</label>
    <input id="invoice_amount" name="invoice_amount" inputmode="numeric" value="<?= e(old_value($values, 'invoice_amount')) ?>" required>
    <?php if (isset($errors['invoice_amount'])): ?><p class="error"><?= e($errors['invoice_amount']) ?></p><?php endif; ?>
  </div>

  <div class="field">
    <label for="invoice_status">Invoice Status</label>
    <select id="invoice_status" name="invoice_status" required>
      <?php foreach (VALID_STATUSES as $status): ?>
        <option value="<?= e($status) ?>" <?= old_value($values, 'invoice_status') === $status ? 'selected' : '' ?>>
          <?= e(ucfirst($status)) ?>
        </option>
      <?php endforeach; ?>
    </select>
    <?php if (isset($errors['invoice_status'])): ?><p class="error"><?= e($errors['invoice_status']) ?></p><?php endif; ?>
  </div>

  <div class="field">
    <label for="document">Invoice PDF</label>
    <input id="document" name="document" type="file" accept="application/pdf">
    <?php if ($currentDocument !== ''): ?>
      <p class="hint">
        Current file:
        <a href="documents/<?= urlencode($currentDocument) ?>.pdf" target="_blank" rel="noopener">View PDF</a>.
        Uploading a new PDF replaces it.
      </p>
    <?php else: ?>
      <p class="hint">Optional. PDF files only.</p>
    <?php endif; ?>
    <?php if (isset($errors['document'])): ?><p class="error"><?= e($errors['document']) ?></p><?php endif; ?>
  </div>

  <div class="form-actions">
    <button class="primary" type="submit"><?= e($buttonText) ?></button>
    <a href="index.php">Cancel</a>
  </div>
</form>
