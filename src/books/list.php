<?php
require __DIR__ . '/../config/db.php';
$pageTitle = 'Books';

$q   = trim($_GET['q'] ?? '');
$cat = $_GET['category'] ?? '';

$sql = 'SELECT b.*, c.name AS category_name FROM books b LEFT JOIN categories c ON c.id = b.category_id WHERE 1=1';
$params = [];
if ($q !== '') {
    $sql .= ' AND (b.title LIKE ? OR b.author LIKE ?)';
    $params[] = "%$q%";
    $params[] = "%$q%";
}
if ($cat !== '' && ctype_digit($cat)) {
    $sql .= ' AND b.category_id = ?';
    $params[] = (int)$cat;
}
$sql .= ' ORDER BY b.created_at DESC, b.id DESC';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$books = $stmt->fetchAll();
$categories = $pdo->query('SELECT id, name FROM categories ORDER BY name')->fetchAll();

$messages = ['added' => 'Book added successfully.', 'updated' => 'Book updated successfully.', 'deleted' => 'Book deleted successfully.'];
$msg = $messages[$_GET['msg'] ?? ''] ?? null;

require __DIR__ . '/../includes/header.php';
?>
<h1>Books</h1>
<?php if ($msg): ?><div class="alert alert-success"><?= e($msg) ?></div><?php endif; ?>

<form method="get" class="filter">
    <input type="text" name="q" placeholder="Search title or author" value="<?= e($q) ?>">
    <select name="category">
        <option value="">All categories</option>
        <?php foreach ($categories as $c): ?>
            <option value="<?= (int)$c['id'] ?>" <?= (string)$cat === (string)$c['id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option>
        <?php endforeach; ?>
    </select>
    <button class="btn" type="submit">Search</button>
    <a class="btn btn-secondary" href="/books/list.php">Reset</a>
    <a class="btn btn-right" href="/books/add.php">+ Add Book</a>
</form>

<div class="table-wrap">
<table>
    <thead>
        <tr><th>#</th><th>Title</th><th>Author</th><th>ISBN</th><th>Category</th><th>Year</th><th>Qty</th><th>Actions</th></tr>
    </thead>
    <tbody>
    <?php if (!$books): ?>
        <tr><td colspan="8" class="empty">No books found.</td></tr>
    <?php endif; ?>
    <?php foreach ($books as $b): ?>
        <tr>
            <td><?= (int)$b['id'] ?></td>
            <td><?= e($b['title']) ?></td>
            <td><?= e($b['author']) ?></td>
            <td><?= e($b['isbn']) ?></td>
            <td><?= e($b['category_name'] ?? 'Uncategorized') ?></td>
            <td><?= (int)$b['year_published'] ?></td>
            <td><?= (int)$b['quantity'] ?></td>
            <td class="row-actions">
                <a class="btn btn-small" href="/books/edit.php?id=<?= (int)$b['id'] ?>">Edit</a>
                <form method="post" action="/books/delete.php" class="inline"
                      onsubmit="return confirm('Delete this book? This cannot be undone.');">
                    <input type="hidden" name="id" value="<?= (int)$b['id'] ?>">
                    <button type="submit" class="btn btn-small btn-danger">Delete</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
