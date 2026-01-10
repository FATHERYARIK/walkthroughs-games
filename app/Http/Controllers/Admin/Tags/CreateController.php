<?php

// Пространство имен, определяющее местоположение этого класса в структуре приложения
namespace App\Http\Controllers\Admin\Tags;

// Импорт базового класса контроллера
use App\Http\Controllers\Controller;

class CreateController extends Controller
{
    // Метод __invoke позволяет использовать этот класс как единственный метод контроллера
    public function __invoke()
    {
        // Возвращение представления, которое содержит форму для создания новой категории
        return view('content.admin.tag.create');
    }
}
