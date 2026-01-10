<?php

// Определение пространства имен для класса контроллера
namespace App\Http\Controllers\Admin\Tags;

// Импорт необходимых классов
use App\Http\Controllers\Controller; // Базовый класс контроллера Laravel
use App\Http\Requests\Admin\Tag\UpdateRequest; // Запрос для валидации данных тега
use App\Models\Tag; // Модель Tag

// Определение класса контроллера UpdateController, который наследует базовый класс Controller
class UpdateController extends Controller
{
    // Определение метода __invoke, который может быть вызван как одиночный действующий контроллер
    // Этот метод принимает два параметра: $request для обработанных данных запроса и $tag для экземпляра модели Tag
    public function __invoke(UpdateRequest $request, Tag $tag)
    {
        // Вызов метода validated() на объекте $request для получения проверенных данных
        $data = $request->validated();
        
        // Обновление модели Tag с использованием проверенных данных
        // Метод update() принимает массив данных и применяет их к атрибутам модели,
        // затем сохраняет изменения в базе данных.
        $tag->update($data);
        
        // После обновления модели, контроллер возвращает представление.
        // Возвращаем представление 'content.admin.tag.show', передавая в него переменную 'tag'
        // Метод compact() создает массив, содержащий переменные и их значения по именам переменных
        return view('content.admin.tag.show', compact('tag'));
    }
}
