<?php
require __DIR__ . '/../config/db.php';
$pageTitle = 'All Books';

$stmt = $pdo->prepare(
    "SELECT b.id, b.title, b.author, b.isbn, b.year_published, b.quantity,
            c.name AS category_name
     FROM books b
     LEFT JOIN categories c ON b.category_id = c.id
     ORDER BY b.title"
);
$stmt->execute();
$books = $stmt->fetchAll(PDO::FETCH_ASSOC);

require __DIR__ . '/../includes/header.php';
?>
<h1>All Books</h1>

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
<?php require __DIR__ . '/../includes/footer.php'; ?>