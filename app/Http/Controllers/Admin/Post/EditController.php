<?php

// Определение пространства имен для контроллера
namespace App\Http\Controllers\Admin\Post;

// Подключение базового класса контроллера Laravel
use App\Http\Controllers\Controller;
// Подключение модели Category
use App\Models\Post;
use App\Models\Category;
use App\Models\Tag;

// Определение класса контроллера EditController
class EditController extends BaseController
{
    // Метод __invoke позволяет вызывать этот контроллер как одиночное действие
    public function __invoke($slug)  // Используем `slug`
    {
        // Найти пост по `slug`
        $post = Post::where('slug', $slug)->firstOrFail(); 
        $category = Category::all();
        $tags = Tag::all();
        // Возвращаем представление для редактирования категории, передавая в него модель категории
        // Использование функции compact для создания массива с переменной 'category',
        // что позволяет передать данные категории в представление
        return view('content.admin.post.edit', compact('post', 'category', 'tags'));
    }
}