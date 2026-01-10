<?php

// Определение пространства имен для класса
namespace App\Http\Controllers\Admin\Post;

// Импорт необходимых классов
use App\Http\Controllers\Controller; // Базовый класс контроллера Laravel
use App\Http\Requests\Admin\Post\UpdateRequest; // Специальный запрос для валидации данных категории
use App\Models\Post; // Модель Category
use Illuminate\Support\Facades\Storage;

class UpdateController extends BaseController
{
    public function __invoke(UpdateRequest $request, $slug)  // Принимает `slug`
    {
        // Найти пост по `slug`
        $post = Post::where('slug', $slug)->firstOrFail();

        // Получить валидацию данных
        $data = $request->validated();

        // Обновление поста
        $this->service->update($data, $post);

        return redirect()->route('admin.post.show', ['slug' => $post->slug]);  // Перенаправление
    }
}
