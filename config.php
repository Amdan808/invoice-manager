<?php
declare(strict_types=1);

const DB_PATH = __DIR__ . '/invoice_manager.sqlite';
const VALID_STATUSES = ['draft', 'pending', 'paid'];

function db(): PDO
{
    static $pdo = null;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $pdo = new PDO('sqlite:' . DB_PATH);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

    return $pdo;
}

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function money(int $amount): string
{
    return '$' . number_format($amount, 0);
}

function current_status(): ?string
{
    $status = $_GET['status'] ?? null;
    return in_array($status, VALID_STATUSES, true) ? $status : null;
}

