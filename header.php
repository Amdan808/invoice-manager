<?php
require_once __DIR__ . '/config.php';
$pageTitle = $pageTitle ?? 'Invoice Manager';
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($pageTitle) ?></title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header class="site-header">
    <div>
      <p class="eyebrow">CST8257 Web Applications Development</p>
      <h1><?= e($pageTitle) ?></h1>
    </div>
    <nav class="nav">
      <a href="index.php">All</a>
      <a href="index.php?status=draft">Draft</a>
      <a href="index.php?status=pending">Pending</a>
      <a href="index.php?status=paid">Paid</a>
      <a class="button-link" href="add.php">Add Invoice</a>
    </nav>
  </header>
  <main class="container">

