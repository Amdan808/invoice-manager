<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= $pageTitle ?? 'Invoice Manager' ?> - Invoice Manager</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header class="site-header">
    <div class="container">
      <a class="brand" href="index.php">Invoice Manager</a>
      <nav class="main-nav">
        <a href="index.php">All</a>
        <a href="draft.php">Draft</a>
        <a href="pending.php">Pending</a>
        <a href="paid.php">Paid</a>
      </nav>
    </div>
  </header>
  <main class="container">