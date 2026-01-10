<?php
// Открывающий PHP тег, обозначает начало PHP кода.

namespace App\Http\Requests\Admin\Post;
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
    {
        // Получаем текущее значение `slug` из запроса
        $currentSlug = $this->route('slug');  // Если в маршруте используется `slug`

        return [
            'title' => 'required|string',
            'preview_image' => 'nullable|file',
            'main_image' => 'nullable|file',
            'logo_image' => 'nullable|file',
            'content' => 'required|string',
            'duration' => 'required|string',
            'language' => 'required|in:Russian,English',
            'age_restriction' => 'required|in:0+,12+,14+,16+,18+,21+',
            'quality' => 'required|in:Full HD,2K,4K',
            'release_date' => 'required|date',
            'category_id' => 'required|integer|exists:categories,id',
            'tag_ids' => 'nullable|array',
            'tag_ids.*' => 'nullable|integer|exists:tags,id',
            'youtube_video_id' => 'required|string',
            'seo_title' => 'nullable|string',
            'seo_description' => 'nullable|string|max:250',
            'seo_keywords' => 'nullable|string',
            // Правило валидации для `slug`
            'slug' => "required|string|unique:posts,slug,$currentSlug,slug",
        ];
    }
}
