<?php

namespace App\Http\Controllers\Main;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Post;

class IndexController extends Controller
{
    public function __invoke()
    {
        // Извлекаем только первые 12 постов вместе с их тегами
        $posts = Post::with('tags')->orderBy('created_at', 'desc')->take(12)->get(); // Использование take(12) для ограничения количества постов
        $seo = [
            'title' => 'Walkthrough of games without comments',
            'description' => 'Explore our exclusive collection of comment-free game walkthroughs. Enjoy pure gameplay and immerse yourself fully in the atmosphere of each game. Our collection includes detailed guides for the most popular games, helping you enjoy gaming experiences to the fullest without distractions.',
            'keywords' => 'comment-free game walkthroughs, no-comment gameplay, silent game guides, pure gameplay walkthroughs, detailed game tutorials, immersive gaming experience, unguided game playthroughs, uninterrupted game videos, popular games walkthroughs, gameplay strategy guides',
            'canonical' => url()->current(),
            'robots' => 'index, follow'
        ];
        return view('content.web.home.index', compact('posts', 'seo'));
    }
}
