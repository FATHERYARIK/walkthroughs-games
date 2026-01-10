<?php

// Пространство имен для организации и управления классом
namespace App\Http\Controllers\Admin\Categories;

// Импорт базового класса контроллера и модели категории
use App\Http\Controllers\Controller;
use App\Models\Category;

// Класс контроллера для удаления категории
class DeleteController extends Controller
{
    // Метод __invoke, используемый для обработки запроса на удаление
    // Принимает модель Category, встроенный механизм внедрения зависимостей Laravel
    // автоматически резолвит модель Category по идентификатору, переданному в URL
    public function __invoke(Category $category)
    {
        // Вызов метода delete на объекте модели, который удаляет указанную категорию из базы данных
        $category->delete();
        
        // После успешного удаления, перенаправление на страницу списка категорий
        // Это позволяет пользователю увидеть актуальный список категорий после удаления одной из них
        return redirect()->route('admin.category.index');
    }
}