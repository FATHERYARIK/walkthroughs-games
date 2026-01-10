<?php

namespace App\Http\Controllers;

use Spatie\Sitemap\Sitemap;
use Spatie\Sitemap\Tags\Url;
use App\Models\Post;
use Illuminate\Support\Facades\Storage;

class SitemapController extends Controller
{
    public function generate()
    {
        $sitemap = Sitemap::create()
            ->add(Url::create('/')->setPriority(1.0))
            ->add(Url::create('/about-us')->setPriority(1.0))
            ->add(Url::create('/contacts')->setPriority(1.0))
            ->add(Url::create('/boost-us')->setPriority(1.0))
            ->add(Url::create('/privacy-policy')->setPriority(1.0))
            ->add(Url::create('/terms-of-use')->setPriority(1.0))
            ->add(Url::create('/walkthroughs')->setPriority(1.0));

        // Динамическое добавление страниц игр с высоким приоритетом
        $posts = Post::all();
        foreach ($posts as $post) {
            $sitemap->add(Url::create("/walkthroughs/{$post->slug}")
                ->setPriority(1.0)
                ->setLastModificationDate($post->updated_at));
        }

        // Сохранение sitemap в public директорию
        $sitemap->writeToFile(public_path('sitemap.xml'));

        // Возврат пустого ответа
        return response()->noContent();
    }
}
