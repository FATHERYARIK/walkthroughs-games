<?php

// Пространство имен определяет локацию этого контроллера в структуре каталогов приложения
namespace App\Http\Controllers\Admin\Users;

// Подключаем классы, которые будут использоваться в этом контроллере
use App\Http\Requests\Admin\User\StoreRequest; // Запрос на создание категории с предварительной валидацией
use App\Models\User; // Eloquent модель категории
use App\Http\Controllers\Controller; // Базовый класс контроллера Laravel
use Illuminate\Support\Facades\Hash;

// Объявление класса StoreController, который наследует базовый контроллер
class StoreController extends Controller
{
    // Метод __invoke позволяет использовать этот класс как одиночный контроллер для обработки запроса
    public function __invoke(StoreRequest $request)
    {
        // Получение и валидация данных запроса
        $data = $request->validated();
        $data['password'] = Hash::make($data['password']);
        User::firstOrCreate(['email' => $data['email']], $data);

        // После создания категории происходит перенаправление пользователя
        // на страницу со списком всех категорий в административной панели
        return redirect()->route('admin.user.index');
    }
}