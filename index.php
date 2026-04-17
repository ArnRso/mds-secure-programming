<?php
session_start();

// Simple router
$page = $_GET['page'] ?? 'home';
$allowed_pages = [
    'home', 'xss-reflected', 'xss-stored', 'sqli', 'csrf', 'clickjacking',
    'path-traversal', 'passwords', 'owasp', 'cryptography', 'env-secrets', 'about'
];

if (!in_array($page, $allowed_pages)) {
    $page = '404';
}

// SQLite DB for stored XSS demo
$db_path = '/tmp/securecours.sqlite';
if (!file_exists($db_path)) {
    $db = new PDO("sqlite:$db_path");
    $db->exec("CREATE TABLE IF NOT EXISTS comments (id INTEGER PRIMARY KEY AUTOINCREMENT, author TEXT, content TEXT, created_at DATETIME DEFAULT CURRENT_TIMESTAMP)");
    $db->exec("CREATE TABLE IF NOT EXISTS comments_safe (id INTEGER PRIMARY KEY AUTOINCREMENT, author TEXT, content TEXT, created_at DATETIME DEFAULT CURRENT_TIMESTAMP)");
    $db->exec("CREATE TABLE IF NOT EXISTS users (id INTEGER PRIMARY KEY AUTOINCREMENT, username TEXT, password TEXT)");
    // Insert demo users with weak passwords
    $db->exec("INSERT INTO users (username, password) VALUES ('admin', 'admin123')");
    $db->exec("INSERT INTO users (username, password) VALUES ('alice', 'password')");
    $db->exec("INSERT INTO users (username, password) VALUES ('bob', '123456')");
} else {
    $db = new PDO("sqlite:$db_path");
}

// CSRF token generation
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

include __DIR__ . '/../includes/layout.php';
