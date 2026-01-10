<?php

// Пространство имен для организации структуры классов по функциональным областям
namespace App\Http\Controllers\Admin\Tags;

// Импорт базового класса контроллера Laravel и модели тега
use App\Http\Controllers\Controller;
use App\Models\Tag;

// Класс контроллера для удаления тега
class DeleteController extends Controller
{
    // Метод __invoke используется для обработки запроса на удаление тега.
    // Laravel автоматически резолвит объект модели Tag по идентификатору, переданному в URL.
    public function __invoke(Tag $tag)
    {
        // Удаление тега из базы данных
        $tag->delete();
        
        // Перенаправление на страницу со списком тегов после успешного удаления.
        // Это позволяет пользователю увидеть обновлённый список тегов.
        return redirect()->route('admin.tag.index');
    }
}
