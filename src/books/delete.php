<?php
// Delete a book. POST only; the confirmation prompt is shown in list.php before submitting.
require __DIR__ . '/../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
    if ($id) {
        $stmt = $pdo->prepare('DELETE FROM books WHERE id = ?');
        $stmt->execute([$id]);
    }
}
header('Location: /books/list.php?msg=deleted');
exit;
