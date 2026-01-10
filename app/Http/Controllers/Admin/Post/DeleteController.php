<?php

// Пространство имен для организации и управления классом
namespace App\Http\Controllers\Admin\Post;

// Импорт базового класса контроллера и модели категории
use App\Http\Controllers\Controller;
use App\Models\Post;

// Класс контроллера для удаления категории
class DeleteController extends BaseController
{
    // Метод __invoke принимает `slug` и удаляет соответствующий пост
    public function __invoke($slug)  // Используем `slug`
    {
        // Извлечение поста по `slug`
        $post = Post::where('slug', $slug)->firstOrFail();  // Возвращает 404, если не найден
        
        // Удаление поста из базы данных
        $post->delete();
        
        // Перенаправление на страницу списка постов после удаления
        return redirect()->route('admin.post.index');  // Возвращает к списку постов
    }
}