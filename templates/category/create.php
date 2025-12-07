<h1>Create New Category</h1>

<form method="post" action="?action=category-create">
    <label>Name:</label><br>
    <input type="text" name="category[name]" required><br><br>

    <label>Description:</label><br>
    <textarea name="category[description]"></textarea><br><br>

    <button type="submit">Create</button>
</form>

<a href="?action=category-index">Back to list</a>
