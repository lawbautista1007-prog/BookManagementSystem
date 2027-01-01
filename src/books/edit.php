<?php
require __DIR__ . '/../config/db.php';
require __DIR__ . '/../includes/validate.php';
$pageTitle = 'Edit Book';

$id = filter_var($_GET['id'] ?? $_POST['id'] ?? null, FILTER_VALIDATE_INT);
if (!$id) { header('Location: /books/list.php'); exit; }

$stmt = $pdo->prepare('SELECT * FROM books WHERE id = ?');
$stmt->execute([$id]);
$book = $stmt->fetch();
if (!$book) { http_response_code(404); die('Book not found. <a href="/books/list.php">Back</a>'); }

$errors = [];
$data = $book;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$errors, $data] = validate_book($_POST);

    if (!$errors) {
        $dup = $pdo->prepare('SELECT id FROM books WHERE isbn = ? AND id <> ?');
        $dup->execute([$data['isbn'], $id]);
        if ($dup->fetch()) {
            $errors[] = 'Another book already uses this ISBN.';
        }
    }

    if (!$errors) {
        $upd = $pdo->prepare('UPDATE books SET title=?, author=?, isbn=?, category_id=?, year_published=?, quantity=? WHERE id=?');
        $upd->execute([$data['title'], $data['author'], $data['isbn'], (int)$data['category_id'], (int)$data['year_published'], (int)$data['quantity'], $id]);
        header('Location: /books/list.php?msg=updated');
        exit;
    }
}
$categories = $pdo->query('SELECT id, name FROM categories ORDER BY name')->fetchAll();
require __DIR__ . '/../includes/header.php';
?>
<h1>Edit Book</h1>
<p>Editing: <strong><?= e($book['title']) ?></strong> (ISBN: <?= e($book['isbn']) ?>)</p>
<p><a href="/books/list.php">&larr; Back to book list</a></p>
<?php foreach ($errors as $err): ?><div class="alert alert-error"><?= e($err) ?></div><?php endforeach; ?>
<form method="post" class="form" novalidate onsubmit="return confirm('Save changes to this book?')">
    <input type="hidden" name="id" value="<?= (int)$id ?>">
    <?php $submit = 'Save Changes'; require __DIR__ . '/_form_fields.php'; ?>
</form>
<?php require __DIR__ . '/../includes/footer.php'; ?>
