<?php
// Открывающий PHP тег, обозначает начало PHP кода.

namespace App\Http\Requests\Admin\Category;
// Объявляет пространство имён для класса. Это означает, что данный класс находится в папке App/Http/Requests/Admin/Category.
// Пространства имён используются для организации кода и избегания конфликтов имен.

use Illuminate\Foundation\Http\FormRequest;
// Подключает базовый класс FormRequest из фреймворка Laravel, который используется для определения правил валидации и авторизации для HTTP запросов.

class UpdateRequest extends FormRequest
// Определяет класс StoreRequest, который наследует возможности и свойства класса FormRequest. Этот класс используется для валидации и авторизации запроса на создание категории.

{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    // Метод authorize определяет, имеет ли текущий пользователь разрешение на выполнение этого запроса.
    {
        return true;
        // Возвращает true, что означает, что любой пользователь авторизован выполнить этот запрос.
        // В реальных приложениях здесь может быть логика проверки прав пользователя.
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, 
     */
    public function rules(): array
    // Метод rules возвращает массив правил валидации, которые будут применены к данным запроса.
    {
        return [
            'title' => 'required|string'
            // Определяет правила валидации для поля 'title'. Поле обязательно должно быть заполнено (required) и быть строкой (string).
        ];
    }
}
