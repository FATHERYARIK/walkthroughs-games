<?php

// Определение пространства имен для класса
namespace App\Http\Controllers\Admin\Categories;

// Импорт необходимых классов
use App\Http\Controllers\Controller; // Базовый класс контроллера Laravel
use App\Http\Requests\Admin\Category\UpdateRequest; // Специальный запрос для валидации данных категории
use App\Models\Category; // Модель Category

// Определение класса контроллера UpdateController, который наследует базовый класс Controller
class UpdateController extends Controller
{
    // Определение метода __invoke, который может быть вызван как одиночный действующий контроллер
    // Этот метод принимает два параметра: $request для обработанных данных запроса и $category для экземпляра модели Category
    public function __invoke(UpdateRequest $request, Category $category)
    {
        // Вызов метода validated() на объекте $request для получения проверенных данных
        $data = $request->validated();
        
        // Обновление модели Category с использованием проверенных данных
        // Метод update() принимает массив данных и применяет их к атрибутам модели,
        // затем сохраняет изменения в базе данных.
        $category->update($data);
        
        // После обновления модели, контроллер возвращает представление.
        // Возвращаем представление 'content.admin.categories.show', передавая в него переменную 'category'
        // Метод compact() создает массив, содержащий переменные и их значения по именам переменных
        return view('content.admin.categories.show', compact('category'));
    }
}
