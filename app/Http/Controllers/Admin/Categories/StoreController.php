<?php

// Пространство имен определяет локацию этого контроллера в структуре каталогов приложения
namespace App\Http\Controllers\Admin\Categories;

// Подключаем классы, которые будут использоваться в этом контроллере
use App\Http\Requests\Admin\Category\StoreRequest; // Запрос на создание категории с предварительной валидацией
use App\Models\Category; // Eloquent модель категории
use App\Http\Controllers\Controller; // Базовый класс контроллера Laravel

// Объявление класса StoreController, который наследует базовый контроллер
class StoreController extends Controller
{
    // Метод __invoke позволяет использовать этот класс как одиночный контроллер для обработки запроса
    public function __invoke(StoreRequest $request)
    {
        // Получение и валидация данных запроса
        $data = $request->validated();

        // Создание новой записи категории или возврат уже существующей с такими же данными
        // Метод firstOrCreate пытается найти запись в базе данных с переданными данными;
        // если такая запись не найдена, то он создаёт новую запись с этими данными
        Category::firstOrCreate($data);

        // После создания категории происходит перенаправление пользователя
        // на страницу со списком всех категорий в административной панели
        return redirect()->route('admin.category.index');
    }
}