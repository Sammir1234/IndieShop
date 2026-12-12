<?php

declare(strict_types=1);

$file = basename($_GET['file'] ?? '');
$path = dirname(__DIR__) . '/storage/covers/' . $file;

if ($file === '' || !is_file($path)) {
    http_response_code(404);
    exit;
}

$extension = strtolower(pathinfo($path, PATHINFO_EXTENSION));
$types = ['jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png', 'webp' => 'image/webp'];
if (!isset($types[$extension])) {
    http_response_code(404);
    exit;
}

header('Content-Type: ' . $types[$extension]);
header('X-Content-Type-Options: nosniff');
header('Content-Length: ' . filesize($path));
readfile($path);
