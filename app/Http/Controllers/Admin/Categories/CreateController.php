<?php

// Пространство имен, определяющее местоположение этого класса в структуре приложения
namespace App\Http\Controllers\Admin\Categories;

// Импорт базового класса контроллера
use App\Http\Controllers\Controller;

// Класс контроллера для страницы создания новой категории
class CreateController extends Controller
{
    // Метод __invoke позволяет использовать этот класс как единственный метод контроллера
    public function __invoke()
    {
        // Возвращение представления, которое содержит форму для создания новой категории
        return view('content.admin.categories.create');
    }
}
