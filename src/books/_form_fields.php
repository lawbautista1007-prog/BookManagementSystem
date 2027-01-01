<?php /* Shared form fields for add.php and edit.php. Expects $data, $categories, $submit */ ?>
<label>Title
    <input type="text" name="title" value="<?= e($data['title']) ?>" maxlength="255" required>
</label>
<label>Author
    <input type="text" name="author" value="<?= e($data['author']) ?>" maxlength="255" required>
</label>
<label>ISBN
    <input type="text" name="isbn" value="<?= e($data['isbn']) ?>" maxlength="20" required>
</label>
<label>Category
    <select name="category_id" required>
        <option value="">-- Select category --</option>
        <?php foreach ($categories as $c): ?>
            <option value="<?= (int)$c['id'] ?>" <?= (string)$data['category_id'] === (string)$c['id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option>
        <?php endforeach; ?>
    </select>
</label>
<label>Year Published
    <input type="number" name="year_published" value="<?= e($data['year_published']) ?>" min="1000" max="<?= date('Y') + 1 ?>" required>
</label>
<label>Quantity
    <input type="number" name="quantity" value="<?= e($data['quantity']) ?>" min="0" required>
</label>
<div class="actions">
    <button type="submit" class="btn"><?= e($submit) ?></button>
    <a class="btn btn-secondary" href="/books/list.php">Cancel</a>
</div>
