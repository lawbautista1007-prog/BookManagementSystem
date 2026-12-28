<?php
require __DIR__ . '/../config/db.php';
$search = trim($_GET['search'] ?? '');
$categoryId = filter_input(INPUT_GET, 'category', FILTER_VALIDATE_INT);
if ($categoryId === false) {
    $categoryId = null;
}

$categoryStmt = $pdo->query('SELECT id, name FROM categories ORDER BY name');
$categories = $categoryStmt->fetchAll(PDO::FETCH_ASSOC);

$sql = "SELECT b.id, b.title, b.author, b.isbn, b.year_published, b.quantity,
               c.name AS category_name
        FROM books b
        LEFT JOIN categories c ON b.category_id = c.id
        WHERE 1 = 1";
$params = [];

if ($search !== '') {
    $sql .= " AND (b.title LIKE :search OR b.author LIKE :search)";
    $params['search'] = '%' . $search . '%';
}

if ($categoryId !== null && $categoryId > 0) {
    $sql .= " AND b.category_id = :category_id";
    $params['category_id'] = $categoryId;
}

$sql .= " ORDER BY b.title";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$books = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Books</title>
</head>
<body>
<h1>All Books</h1>

<form method="get" action="/books/list.php">
    <label for="search">Search title or author:</label>
    <input type="search" id="search" name="search"
           value="<?= htmlspecialchars($search) ?>"
           placeholder="Enter title or author">

    <label for="category">Category:</label>
    <select id="category" name="category">
        <option value="">All categories</option>
        <?php foreach ($categories as $category): ?>
            <option value="<?= (int)$category['id'] ?>"
                <?= $categoryId === (int)$category['id'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($category['name']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <button type="submit">Search</button>
    <a href="/books/list.php">Reset</a>
</form>

<table border="1" cellpadding="6">
    <tr>
        <th>Title</th>
        <th>Author</th>
        <th>ISBN</th>
        <th>Category</th>
        <th>Year</th>
        <th>Quantity</th>
    </tr>
    <?php if (empty($books)): ?>
    <tr>
        <td colspan="6">No books found.</td>
    </tr>
    <?php else: ?>
        <?php foreach ($books as $book): ?>
        <tr>
            <td><?= htmlspecialchars($book['title']) ?></td>
            <td><?= htmlspecialchars($book['author']) ?></td>
            <td><?= htmlspecialchars($book['isbn']) ?></td>
            <td><?= htmlspecialchars($book['category_name'] ?? 'Uncategorized') ?></td>
            <td><?= (int)$book['year_published'] ?></td>
            <td><?= (int)$book['quantity'] ?></td>
        </tr>
        <?php endforeach; ?>
    <?php endif; ?>
</table>
</body>
</html>