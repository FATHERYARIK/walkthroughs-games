<?php

// Пространство имен, определяющее местоположение этого класса в структуре приложения
namespace App\Http\Controllers\Admin\Users;

// Импорт базового класса контроллера
use App\Http\Controllers\Controller;
use App\Models\User;


// Класс контроллера для страницы создания новой категории
class CreateController extends Controller
{
    // Метод __invoke позволяет использовать этот класс как единственный метод контроллера
    public function __invoke()
    {
        $roles = User::getRoles();
        // Возвращение представления, которое содержит форму для создания новой категории
        return view('content.admin.user.create', compact('roles'));
    }
}
