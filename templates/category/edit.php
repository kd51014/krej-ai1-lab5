<h1>Edit Category</h1>

<form method="post" action="?action=category-edit&id=<?= $category->getId() ?>">
    <label>Name:</label><br>
    <input type="text" name="category[name]" value="<?= htmlspecialchars($category->getName()) ?>" required><br><br>

    <label>Description:</label><br>
    <textarea name="category[description]"><?= htmlspecialchars($category->getDescription()) ?></textarea><br><br>

    <button type="submit">Save</button>
</form>

<a href="?action=category-index">Back to list</a>
