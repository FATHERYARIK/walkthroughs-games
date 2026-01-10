<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ImageUploadController extends Controller
{
    public function store(Request $request)
{
    if ($request->hasFile('file')) {
        $file = $request->file('file');
        $path = $file->store('public/images');

        // Генерация абсолютного URL до файла
        $url = asset(Storage::url($path));

        return response()->json(['url' => $url]);
    }

    return response()->json(['error' => 'Ошибка загрузки файла'], 400);
}
}
