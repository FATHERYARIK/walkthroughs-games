<?php

// Определяем пространство имен для текущего класса. Это помогает избежать конфликтов имен классов и функций.
namespace App\Http\Controllers\Admin;

// Импортируем базовый контроллер Laravel, который предоставляет набор полезных методов и свойств.
use App\Http\Controllers\Controller;


// Объявляем класс AdminController, который наследует базовый класс Controller.
// Это дает AdminController доступ ко всем методам и свойствам базового контроллера.
class AdminController extends Controller
{
    // Определяем магический метод __invoke(), который позволяет объектам этого класса быть вызванными как функции.
    // Этот метод будет автоматически вызван, когда маршрут указывает на этот контроллер как на invokable контроллер.
    public function __invoke()
    {
        return view('content.admin.home.index');
    }
}