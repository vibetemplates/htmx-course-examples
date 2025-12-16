<?php
// actions/preview.php

$message = $_GET['message'] ?? '';
$message = htmlspecialchars($message);

if ($message === '') {
    echo 'Waiting for input...';
    exit;
}

echo "You typed: <strong>$message</strong>";
