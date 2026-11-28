<?php

function cipher(string $str, int $shift): string
{
    global $alphabet;
    $length = strlen($alphabet);
    $shift  = (($shift % $length) + $length) % $length; // ook negatieve shifts
    $output = "";

    foreach (str_split($str) as $char) {
        $index = strpos($alphabet, strtolower($char));

        if ($index === false) {
            $output .= $char;
            continue;
        }

        $new     = $alphabet[($index + $shift) % $length];
        $output .= ctype_upper($char) ? strtoupper($new) : $new;
    }

    return $output;
}

function decipher(string $str, int $shift): string
{
    return cipher($str, -$shift);
}

$message = $_POST['message'] ?? '';
$shift   = (int) ($_POST['shift'] ?? 3);
$mode    = $_POST['mode'] ?? 'cipher';
$result  = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $result = $mode === 'decipher'
        ? decipher($message, $shift)
        : cipher($message, $shift);
}

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

?>
