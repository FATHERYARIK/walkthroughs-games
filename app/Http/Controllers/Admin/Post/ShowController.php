<?php

// Пространственное определение для организации контроллера
namespace App\Http\Controllers\Admin\Post;

// Импорт базового класса контроллера Laravel
use App\Http\Controllers\Controller;
// Импорт модели Category
use App\Models\Post;

// Определение класса контроллера ShowController
class ShowController extends BaseController
{
    // Метод __invoke принимает строку `slug` вместо объекта `Post`
    public function __invoke($slug)
    {
        // Извлечение объекта `Post` по `slug`
        $post = Post::where('slug', $slug)->firstOrFail();  // Возвращает 404, если не найден

        // Возвращает представление для отображения информации о посте
        return view('content.admin.post.show', compact('post'));  // Передача `post` в представление
    }
}