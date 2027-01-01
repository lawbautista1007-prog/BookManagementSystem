<?php
require __DIR__ . '/config/db.php';
$totalBooks  = (int)$pdo->query('SELECT COUNT(*) FROM books')->fetchColumn();
$totalCopies = (int)$pdo->query('SELECT COALESCE(SUM(quantity),0) FROM books')->fetchColumn();
$totalCats   = (int)$pdo->query('SELECT COUNT(*) FROM categories')->fetchColumn();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Management System</title>
</head>
<body>
<h1>Book Management System</h1>
<div class="cards">
    <div class="card"><span class="num"><?= $totalBooks ?></span>Book titles</div>
    <div class="card"><span class="num"><?= $totalCopies ?></span>Total copies</div>
    <div class="card"><span class="num"><?= $totalCats ?></span>Categories</div>
</div>
<p class="actions">
    <a class="btn" href="/books/list.php">View Books</a>
    <a class="btn btn-secondary" href="/books/add.php">Add a Book</a>
    <a class="btn btn-secondary" href="/categories/index.php">Manage Categories</a>
</p>
</body>
</html>
