<?php
// Delete a book. POST only; the confirmation prompt is in list.php.
require __DIR__ . '/../config/db.php';

$location = '/books/list.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
    if ($id) {
        $stmt = $pdo->prepare('DELETE FROM books WHERE id = ?');
        $stmt->execute([$id]);
        // Show the success message only if a row was really removed.
        if ($stmt->rowCount() > 0) {
            $location .= '?msg=deleted';
        }
    }
}

header('Location: ' . $location);
exit;