<?php
function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle ?? 'Book Management System') ?></title>
    <link rel="stylesheet" href="/assets/css/style.css">
    <script src="/assets/js/app.js" defer></script>
</head>
<body>
<nav class="navbar">
    <a class="brand" href="/index.php">Book Management</a>
    <div>
        <a href="/books/list.php">Books</a>
        <a href="/books/add.php">Add Book</a>
        <a href="/categories/index.php">Categories</a>
    </div>
</nav>
<main class="container">
