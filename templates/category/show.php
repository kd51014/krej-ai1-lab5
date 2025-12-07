<?php if (!$category): ?>
    <p>Category not found.</p>
<?php else: ?>
    <h1><?= htmlspecialchars($category->getName()) ?></h1>
    <p><?= htmlspecialchars($category->getDescription()) ?></p>

    <a href="?action=category-edit&id=<?= $category->getId() ?>">Edit</a>
    <a href="?action=category-delete&id=<?= $category->getId() ?>" onclick="return confirm('Are you sure you want to delete this category?');">Delete</a>
    <a href="?action=category-index">Back to list</a>
<?php endif; ?>
