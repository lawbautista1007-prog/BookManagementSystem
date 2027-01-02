<?php
require __DIR__ . '/config/db.php';
$pageTitle = 'Book Management System';
$totalBooks  = (int)$pdo->query('SELECT COUNT(*) FROM books')->fetchColumn();
$totalCopies = (int)$pdo->query('SELECT COALESCE(SUM(quantity),0) FROM books')->fetchColumn();
$totalCats   = (int)$pdo->query('SELECT COUNT(*) FROM categories')->fetchColumn();
require __DIR__ . '/includes/header.php';
?>
<section class="hero">
    <div>
        <p class="eyebrow">Library overview</p>
        <h1>Book Management System</h1>
        <p class="hero-text">Organize titles, track copies, and keep your categories up to date.</p>
    </div>
    <a class="btn" href="/books/add.php">+ Add a new book</a>
</section>

<div class="cards">
    <article class="card">
        <span class="card-label">Book titles</span>
        <span class="num"><?= $totalBooks ?></span>
        <a href="/books/list.php">View collection &rarr;</a>
    </article>
    <article class="card">
        <span class="card-label">Total copies</span>
        <span class="num"><?= $totalCopies ?></span>
        <span class="card-detail">Available inventory</span>
    </article>
    <article class="card">
        <span class="card-label">Categories</span>
        <span class="num"><?= $totalCats ?></span>
        <a href="/categories/index.php">Manage categories &rarr;</a>
    </article>
</div>

<section class="quick-actions" aria-label="Quick actions">
    <h2>Quick actions</h2>
    <div class="actions">
        <a class="btn" href="/books/list.php">View Books</a>
        <a class="btn btn-secondary" href="/books/add.php">Add a Book</a>
        <a class="btn btn-secondary" href="/categories/index.php">Manage Categories</a>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
