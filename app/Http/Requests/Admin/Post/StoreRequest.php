<?php
namespace App\Http\Requests\Admin\Post;

use Illuminate\Foundation\Http\FormRequest;

class StoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, string> Массив с правилами валидации, ключи - имена полей, значения - правила.
     */
    public function rules(): array
    {
        return [
            'title' => 'required|string',
            'preview_image' => 'required|file',
            'main_image' => 'required|file',
            'logo_image' => 'required|file',
            'content' => 'required|string',
            'duration' => 'required|string', // Duration - обязательное текстовое поле
            'language' => 'required|in:Russian,English', // Language - обязательное текстовое поле
            'age_restriction' => 'required|in:0+,12+,14+,16+,18+,21+', // Age restriction - выбор из перечисленных значений
            'quality' => 'required|in:Full HD,2K,4K', // Quality - выбор из перечисленных значений
            'release_date' => 'required|date', // Release date - обязательная дата
            'category_id' => 'required|integer|exists:categories,id',
            'tag_ids' => 'nullable|array',
            'tag_ids.*' => 'nullable|integer|exists:tags,id',
            'youtube_video_id' => 'required|string',
            'slug' => 'required|string|unique:posts,slug',
            'seo_title' => 'nullable|string',
            'seo_description' => 'nullable|string|max:250', // SEO описание, ограничение до 160 символов
            'seo_keywords' => 'nullable|string', // Значение должно быть уникальным и соответствовать определенному шаблону
        ];
    }
}
