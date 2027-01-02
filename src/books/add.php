<?php
require __DIR__ . '/../config/db.php';
require __DIR__ . '/../includes/validate.php';
$pageTitle = 'Add Book';
$errors = [];
$data = ['title'=>'','author'=>'','isbn'=>'','category_id'=>'','year_published'=>'','quantity'=>'1'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$errors, $data] = validate_book($_POST);
    if (!$errors) {
        $dup = $pdo->prepare('SELECT id FROM books WHERE isbn = ?');
        $dup->execute([$data['isbn']]);
        if ($dup->fetch()) {
            $errors[] = 'A book already uses this ISBN.';
        } else {
            $stmt = $pdo->prepare('INSERT INTO books (title, author, isbn, category_id, year_published, quantity) VALUES (?, ?, ?, ?, ?, ?)');
            $stmt->execute([$data['title'], $data['author'], $data['isbn'], (int)$data['category_id'], (int)$data['year_published'], (int)$data['quantity']]);
            header('Location: /books/list.php?msg=added');
            exit;
        }
    }
}
$categories = $pdo->query('SELECT id, name FROM categories ORDER BY name')->fetchAll();
require __DIR__ . '/../includes/header.php';
?>
<h1>Add Book</h1>
<?php foreach ($errors as $err): ?><div class="alert alert-error"><?= e($err) ?></div><?php endforeach; ?>
<form method="post" class="form" novalidate>
    <?php $submit = 'Add Book'; require __DIR__ . '/_form_fields.php'; ?>
</form>
<?php require __DIR__ . '/../includes/footer.php'; ?>
