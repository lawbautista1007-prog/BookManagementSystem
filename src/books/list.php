<?php
require __DIR__ . '/../config/db.php';
$pageTitle = 'Books';

$search = trim($_GET['search'] ?? '');
$categoryId = filter_var($_GET['category_id'] ?? '', FILTER_VALIDATE_INT);
$categoryId = $categoryId ?: null;

$sql = 'SELECT b.id, b.title, b.author, b.isbn, b.year_published, b.quantity,
               c.name AS category_name
        FROM books b
        LEFT JOIN categories c ON c.id = b.category_id';
$where = [];
$params = [];

if ($search !== '') {
    $where[] = '(b.title LIKE ? OR b.author LIKE ?)';
    $params[] = '%' . $search . '%';
    $params[] = '%' . $search . '%';
}
if ($categoryId) {
    $where[] = 'b.category_id = ?';
    $params[] = $categoryId;
}
if ($where) {
    $sql .= ' WHERE ' . implode(' AND ', $where);
}
$sql .= ' ORDER BY b.title';

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$books = $stmt->fetchAll();
$categories = $pdo->query('SELECT id, name FROM categories ORDER BY name')->fetchAll();

$messages = [
    'added' => 'Book added successfully.',
    'updated' => 'Book updated successfully.',
    'deleted' => 'Book deleted successfully.',
];
$message = $messages[$_GET['msg'] ?? ''] ?? null;

require __DIR__ . '/../includes/header.php';
?>
<div class="page-heading">
    <div>
        <p class="eyebrow">Inventory</p>
        <h1>Books</h1>
    </div>
    <a class="btn" href="/books/add.php">+ Add Book</a>
</div>

<?php if ($message): ?>
    <div class="alert alert-success"><?= e($message) ?></div>
<?php endif; ?>

<form method="get" class="filter">
    <input type="search" name="search" value="<?= e($search) ?>" placeholder="Search title or author">
    <select name="category_id">
        <option value="">All categories</option>
        <?php foreach ($categories as $category): ?>
            <option value="<?= (int)$category['id'] ?>" <?= $categoryId === (int)$category['id'] ? 'selected' : '' ?>>
                <?= e($category['name']) ?>
            </option>
        <?php endforeach; ?>
    </select>
    <button class="btn" type="submit">Filter</button>
    <?php if ($search !== '' || $categoryId): ?>
        <a class="btn btn-secondary" href="/books/list.php">Clear</a>
    <?php endif; ?>
</form>

<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>Title</th>
                <th>Author</th>
                <th>ISBN</th>
                <th>Category</th>
                <th>Year</th>
                <th>Copies</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php if (!$books): ?>
            <tr><td colspan="7" class="empty">No books match your search.</td></tr>
        <?php endif; ?>
        <?php foreach ($books as $book): ?>
            <tr>
                <td><strong><?= e($book['title']) ?></strong></td>
                <td><?= e($book['author']) ?></td>
                <td><?= e($book['isbn']) ?></td>
                <td><?= e($book['category_name'] ?: 'Uncategorized') ?></td>
                <td><?= (int)$book['year_published'] ?></td>
                <td><span class="quantity"><?= (int)$book['quantity'] ?></span></td>
                <td class="row-actions">
                    <a class="btn btn-small" href="/books/edit.php?id=<?= (int)$book['id'] ?>">Edit</a>
                    <form method="post" action="/books/delete.php" class="inline delete-form">
                        <input type="hidden" name="id" value="<?= (int)$book['id'] ?>">
                        <button type="submit" class="btn btn-small btn-danger" data-delete-title="<?= e($book['title']) ?>">Delete</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>