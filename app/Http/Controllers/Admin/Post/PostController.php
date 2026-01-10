<?php

namespace App\Http\Controllers\Admin\Post;
use Illuminate\Http\Request; // Добавлен импорт для использования Request
use Illuminate\Support\Facades\Storage; // Добавлен импорт для использования Storage
use App\Models\Post;

class PostController extends BaseController
{
    public function __invoke()  // Метод для отображения всех постов
    {
        // Получить все посты из базы данных
        $posts = Post::all();

        // Передать посты в представление
        return view('content.admin.post.index', compact('posts'));
    }

    public function uploadImage(Request $request)
{
    $request->validate([
        'file' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
    ]);

    $path = $request->file->store('images', 'public');
    return response()->json(['url' => Storage::url($path)]);
}

}