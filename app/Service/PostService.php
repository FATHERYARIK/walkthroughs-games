<?php

// Определение пространства имен для класса, которое помогает организовать код и избегать конфликтов имен.
namespace App\Service;

// Импорт модели Post из Laravel Eloquent для работы с базой данных.
use App\Models\Post;

// Импорт класса Storage для работы с файловой системой.
use Illuminate\Support\Facades\Storage;

// Импорт фасада DB для работы с транзакциями базы данных.
use Illuminate\Support\Facades\DB;

// Объявление класса PostService
class PostService
{
    // Метод для сохранения нового поста
    public function store($data)
    {
        try {
            // Начало транзакции базы данных
            DB::beginTransaction();

            // Обработка тегов
            $tagIds = $data['tag_ids'] ?? [];  // Убедитесь, что `tag_ids` существует
            unset($data['tag_ids']);

            // Обработка изображений
            foreach (['preview_image', 'main_image', 'logo_image'] as $key) {
                if (isset($data[$key])) {
                    $data[$key] = Storage::disk('public')->put('/images', $data[$key]);  // Загрузка изображений
                }
            }

            // Создание нового поста с данными
            $post = Post::create($data);  // Используем `create` вместо `firstOrCreate`

            // Привязка тегов к посту
            $post->tags()->attach($tagIds);  // Привязка тегов к посту

            // Завершение транзакции
            DB::commit();

        } catch (\Exception $exception) {
            DB::rollback();  // Откат транзакции при ошибке
            abort(500);  // Возвращение ошибки 500
        }
    }

    // Метод для обновления существующего поста
    public function update($data, $post)
    {
        try {
            // Начало транзакции базы данных
            DB::beginTransaction();

            // Обработка тегов
            $tagIds = $data['tag_ids'] ?? [];  // Используем пустой массив, если `tag_ids` не существует
            unset($data['tag_ids']);

            // Обработка изображений
            foreach (['preview_image', 'main_image', 'logo_image'] as $key) {
                if (isset($data[$key])) {
                    $data[$key] = Storage::disk('public')->put('/images', $data[$key]);
                }
            }

            // Обновление данных поста
            $post->update($data);

            // Синхронизация тегов с постом
            $post->tags()->sync($tagIds);

            // Завершение транзакции
            DB::commit();

        } catch (\Exception $exception) {
            DB::rollback();  // Откат при ошибке
            abort(500);  // Возвращение ошибки 500
        }

        // Возвращение обновленного поста
        return $post;
    }
}
