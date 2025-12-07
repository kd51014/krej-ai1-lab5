<h1>Categories</h1>

<?php if (!empty($categories)): ?>
    <ul>
        <?php foreach ($categories as $category): ?>
            <li>
                <a href="?action=category-show&id=<?= $category->getId() ?>">
                    <?= htmlspecialchars($category->getName()) ?>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
<?php else: ?>
    <p>No categories found.</p>
<?php endif; ?>

<a href="?action=category-create">Create new category</a>
