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
        <a href="index.php?status=all">All</a>
        <a href="index.php?status=draft">Draft</a>
        <a href="index.php?status=pending">Pending</a>
        <a href="index.php?status=paid">Paid</a>
        <a class="btn btn-small" href="add.php">+ Add</a>
      </nav>
    </div>
  </header>
  <main class="container">