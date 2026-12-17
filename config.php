<?php
session_start();

// Default XAMPP settings. The database and table are created automatically.
try {
    $pdo = new PDO('mysql:host=localhost;charset=utf8mb4', 'root', '', [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ]);
    $pdo->exec('CREATE DATABASE IF NOT EXISTS labexam');
    $pdo->exec('USE labexam');
    $pdo->exec('CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(60) NOT NULL,
        email VARCHAR(120) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )');
} catch (PDOException $ex) {
    exit('Cannot connect to the database. Start MySQL in XAMPP, then reload.');
}

if (empty($_SESSION['token'])) {
    $_SESSION['token'] = bin2hex(random_bytes(32));
}

function e($value) { return htmlspecialchars($value, ENT_QUOTES, 'UTF-8'); }

function post($key) {
    return isset($_POST[$key]) && is_string($_POST[$key]) ? $_POST[$key] : '';
}

function valid_token() { return hash_equals($_SESSION['token'], post('token')); }

function field($name, $label, $type, $errors, $value = '') {
    $error = $errors[$name] ?? '';
    echo '<label for="' . $name . '">' . $label . '</label>';
    echo '<input id="' . $name . '" name="' . $name . '" type="' . $type . '" value="' . e($value) . '"'
        . ($error ? ' class="invalid" aria-describedby="' . $name . '-error"' : '') . ' required>';
    if ($error) {
        echo '<p class="error" id="' . $name . '-error">' . e($error) . '</p>';
    }
}

function page_top($title) {
    echo '<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>' . e($title) . '</title>
<link href="https://fonts.googleapis.com/css2?family=Atkinson+Hyperlegible:wght@400;700&family=Bricolage+Grotesque:wght@700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/style.css"></head><body><main class="card">
<aside><div class="keyhole"></div><p>Your space, safely locked.</p></aside><section>';
}

function page_bottom() {
    echo '</section></main><script src="assets/script.js"></script></body></html>';
}
