<?php
require __DIR__ . '/data.php';

function getInvoiceNumber(int $length = 5): string
{
    $letters = range('A', 'Z');
    $number = [];

    for ($i = 0; $i < $length; $i++) {
        $number[] = $letters[random_int(0, count($letters) - 1)];
    }

    return implode('', $number);
}