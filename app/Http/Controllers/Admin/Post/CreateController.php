<?php

// Пространство имен, определяющее местоположение этого класса в структуре приложения
namespace App\Http\Controllers\Admin\Post;
use App\Models\Category;
use App\Models\Tag;

// Импорт базового класса контроллера
use App\Http\Controllers\Controller;



// Класс контроллера для страницы создания новой категории
class CreateController extends BaseController
{
    // Метод __invoke позволяет использовать этот класс как единственный метод контроллера
    public function __invoke()
    {
        // Возвращение представления, которое содержит форму для создания новой категории
        $category = Category::all();
        $tags = Tag::all();
        return view('content.admin.post.create', compact('category', 'tags'));
    }
}
