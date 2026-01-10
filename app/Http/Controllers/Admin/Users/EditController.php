<?php

// Определение пространства имен для контроллера
namespace App\Http\Controllers\Admin\Users;

// Подключение базового класса контроллера Laravel
use App\Http\Controllers\Controller;
// Подключение модели Category
use App\Models\User;

// Определение класса контроллера EditController
class EditController extends Controller
{
    // Метод __invoke позволяет вызывать этот контроллер как одиночное действие
    public function __invoke(User $user)
    {
        $roles = User::getRoles();
        // Возвращаем представление для редактирования категории, передавая в него модель категории
        // Использование функции compact для создания массива с переменной 'category',
        // что позволяет передать данные категории в представление
        return view('content.admin.user.edit', compact('user', 'roles'));
    }
}