<?php

// Пространственное определение для организации контроллера
namespace App\Http\Controllers\Admin\Categories;

// Импорт базового класса контроллера Laravel
use App\Http\Controllers\Controller;
// Импорт модели Category
use App\Models\Category;

// Определение класса контроллера ShowController
class ShowController extends Controller
{
    // Метод __invoke используется для обработки запроса на просмотр деталей категории
    public function __invoke(Category $category)
    {
        // Возвращение представления для показа информации о категории
        // Использование функции compact позволяет передать экземпляр категории в представление,
        // где она может быть использована для отображения деталей
        return view('content.admin.categories.show', compact('category'));
    }
}