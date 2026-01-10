<?php

// Пространство имен определяет локацию этого контроллера в структуре каталогов приложения
namespace App\Http\Controllers\Admin\Post;
use Illuminate\Http\Request; // Добавлен импорт для использования Request
use App\Http\Requests\Admin\Post\StoreRequest; // Запрос на создание категории с предварительной валидацией
use Illuminate\Support\Facades\Storage;

class StoreController extends BaseController
{
    public function __invoke(StoreRequest $request) {
    $data = $request->validated();
    $this->service->store($data);
    return redirect()->route('admin.post.index');
    }

    public function uploadImage(Request $request)
{
    $request->validate([
        'file' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
    ]);

    $path = $request->file('file')->store('images', 'public');
    return response()->json(['url' => Storage::url($path)]);
}

}