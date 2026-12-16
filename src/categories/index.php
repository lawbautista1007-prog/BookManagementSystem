<?php
require __DIR__ . '/../config/db.php';
$pageTitle = 'Categories';
$errors = [];
$success = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    if ($name === '' || mb_strlen($name) > 100) {
        $errors[] = 'Category name is required (max 100 characters).';
    } else {
        $chk = $pdo->prepare('SELECT COUNT(*) FROM categories WHERE name = ?');
        $chk->execute([$name]);
        if ($chk->fetchColumn() > 0) {
            $errors[] = 'That category already exists.';
        } else {
            $ins = $pdo->prepare('INSERT INTO categories (name) VALUES (?)');
            $ins->execute([$name]);
            $success = 'Category added.';
        }
    }
}
$categories = $pdo->query('SELECT c.id, c.name, COUNT(b.id) AS book_count
                           FROM categories c LEFT JOIN books b ON b.category_id = c.id
                           GROUP BY c.id, c.name ORDER BY c.name')->fetchAll();
require __DIR__ . '/../includes/header.php';
?>
<h1>Categories</h1>
<?php if ($success): ?><div class="alert alert-success"><?= e($success) ?></div><?php endif; ?>
<?php foreach ($errors as $err): ?><div class="alert alert-error"><?= e($err) ?></div><?php endforeach; ?>

<form method="post" class="filter">
    <input type="text" name="name" placeholder="New category name" maxlength="100" required>
    <button class="btn" type="submit">Add Category</button>
</form>

<div class="table-wrap">
<table>
    <thead><tr><th>#</th><th>Name</th><th>Books</th></tr></thead>
    <tbody>
    <?php if (!$categories): ?><tr><td colspan="3" class="empty">No categories yet.</td></tr><?php endif; ?>
    <?php foreach ($categories as $c): ?>
        <tr>
            <td><?= (int)$c['id'] ?></td>
            <td><?= e($c['name']) ?></td>
            <td><?= (int)$c['book_count'] ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
