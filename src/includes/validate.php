<?php
// Shared validation for add/edit book forms. Returns [errors, cleanData].
function validate_book(array $in): array {
    $errors = [];
    $d = [
        'title'          => trim($in['title'] ?? ''),
        'author'         => trim($in['author'] ?? ''),
        'isbn'           => trim($in['isbn'] ?? ''),
        'category_id'    => $in['category_id'] ?? '',
        'year_published' => trim($in['year_published'] ?? ''),
        'quantity'       => trim($in['quantity'] ?? ''),
    ];
    if ($d['title'] === '' || mb_strlen($d['title']) > 255) $errors[] = 'Title is required (max 255 characters).';
    if ($d['author'] === '' || mb_strlen($d['author']) > 255) $errors[] = 'Author is required (max 255 characters).';
    if (!preg_match('/^[0-9Xx-]{10,20}$/', $d['isbn'])) $errors[] = 'ISBN must be 10-20 characters (digits, X or dashes).';
    if (!ctype_digit((string)$d['category_id'])) $errors[] = 'Please select a category.';
    $yr = filter_var($d['year_published'], FILTER_VALIDATE_INT);
    if ($yr === false || $yr < 1000 || $yr > (int)date('Y') + 1) $errors[] = 'Enter a valid year published.';
    $qty = filter_var($d['quantity'], FILTER_VALIDATE_INT);
    if ($qty === false || $qty < 0) $errors[] = 'Quantity must be 0 or more.';
    return [$errors, $d];
}
