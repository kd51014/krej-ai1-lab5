<?php
namespace App\Controller;

use App\Model\Category;
use App\Service\Templating;
use App\Service\Router;

class CategoryController
{
    public function indexAction(Templating $templating, Router $router): string
    {
        $categories = Category::findAll();
        return $templating->render('category/index.php', ['categories' => $categories]);
    }

    public function showAction(int $id, Templating $templating, Router $router): string
    {
        $category = Category::find($id);

        if (!$category) {
            return "Category not found";
        }

        return $templating->render('category/show.php', ['category' => $category]);
    }

    public function createAction(?array $data, Templating $templating, Router $router): string
    {
        if ($data) {
            $category = new Category();
            $category->fill($data);
            $category->save();
            return $templating->render('category/show.php', ['category' => $category]);
        }

        return $templating->render('category/create.php');
    }

    public function editAction(int $id, ?array $data, Templating $templating, Router $router): string
    {
        $category = Category::find($id);
        if (!$category) return "Category not found";

        if ($data) {
            $category->fill($data);
            $category->save();
            return $templating->render('category/show.php', ['category' => $category]);
        }

        return $templating->render('category/edit.php', ['category' => $category]);
    }

    public function deleteAction(int $id, Router $router): string
    {
        $category = Category::find($id);
        if ($category) {
            $category->delete();
        }
        // po usunięciu powrot do listy
        return header('Location: ?action=category-index');
    }
}
