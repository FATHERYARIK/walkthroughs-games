<?php

namespace App\Http\Controllers\Main;
use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\Category;

class StaticPageController extends Controller
{
    /**
     * Отображение страницы с описанием игровых прохождений.
     */
    public function walkthroughs()
    {   
        $seo = [
            'title' => 'Explore pure game walkthroughs',
            'description' => 'Browse our catalog of video game walkthroughs with no commentary. Dive into a pure gaming experience, immerse yourself in game worlds, and appreciate intricate game mechanics and stories at your pace.',
            'keywords' => 'video game walkthroughs, no commentary gameplay, pure gaming experience, immersive gameplay, game mechanics, video game stories, gameplay catalog, No Comment Games, explore video games, uninterrupted gaming',
            'canonical' => url()->current(),
            'robots' => 'index, follow'
        ];
        $breadcrumbs = [
            ['name' => 'Main', 'url' => '/'],
            ['name' => 'Walkthroughs', 'url' => null]
        ];
        $posts = Post::with('tags')->orderBy('created_at', 'desc')->paginate(8);
        return view('content.web.walkthroughs.index', compact('posts', 'seo', 'breadcrumbs'));
    }

    /**
     * Отображение страницы "О нас".
     */
    public function aboutUs()
    {
        $seo = [
            'title' => 'About No Comment Games - pure gameplay experience',
            'description' => 'Discover No Comment Games, your ultimate destination for unadulterated video game playthroughs. Experience games as they were meant to be, with the original ambiance, soundtrack, and narrative untouched by external commentary.',
            'keywords' => 'No Comment Games, pure gameplay, unadulterated video game playthroughs, game original ambiance, game soundtrack, narrative-focused gameplay, commentary-free gaming, immersive game experience, video game playthroughs',
            'canonical' => url()->current(),
            'robots' => 'index, follow'
        ];
        $breadcrumbs = [
            ['name' => 'Main', 'url' => '/'],
            ['name' => 'About us', 'url' => null]
        ];
        return view('content.web.about-us.index', compact('seo', 'breadcrumbs'));
    }

    public function game($slug)
    {
        // Получаем пост по его slug
        $post = Post::where('slug', $slug)->firstOrFail();

        $seo = [
            'title' => $post->seo_title ?? $post->title,
            'description' => $post->seo_description ?? $post->excerpt,
            'keywords' => $post->seo_keywords,
            'canonical' => url()->current(),
            'robots' => 'index, follow'
        ];

        $breadcrumbs = [
            ['name' => 'Main', 'url' => '/'],
            ['name' => 'Walkthroughs', 'url' => route('walkthroughs')],
            ['name' => $post->title, 'url' => null]
        ];
    
        // Загружаем 4 постов с тегами в случайном порядке
        $posts = Post::with('tags')
            ->inRandomOrder()
            ->take(6)
            ->get();
    
        // Загружаем посты с категориями
        $categories = Category::all(); // Получаем все категории

    
        // Возвращаем представление с компактными переменными
        return view('content.web.game.index', compact('post', 'posts', 'categories', 'seo', 'breadcrumbs'));
    }

    /**
     * Отображение страницы контактов.
     */
    public function contacts()
    {
        $seo = [
            'title' => 'Get in touch with No Comment Games today!',
            'description' => 'Have a question or suggestion for No Comment Games? Don`t hesitate to reach out! Contact us via email or follow us on social media to get connected. We`re excited to hear from you!',
            'keywords' => 'contact No Comment Games, connect with No Comment Games, No Comment Games support, No Comment Games customer service, No Comment Games social media, reach out to No Comment Games, No Comment Games help, communicate with No Comment Games, No Comment Games inquiry, No Comment Games feedback',
            'canonical' => url()->current(),
            'robots' => 'index, follow'
        ];

        $breadcrumbs = [
            ['name' => 'Main', 'url' => '/'],
            ['name' => 'Contacts', 'url' => null]
        ];
        return view('content.web.contacts.index', compact('seo', 'breadcrumbs'));
    }

    /**
     * Отображение страницы поддержки проекта.
     */
    public function boostUs()
    {
        $seo = [
            'title' => 'Support No Comment Games - help us create more quality content!',
            'description' => 'Your support enables us to continue producing high-quality gaming content. Every contribution helps! Support No Comment Games today and help us bring more of the gaming content you love.',
            'keywords' => 'support No Comment Games, contribute to gaming, help produce gaming content, gaming community support, quality gaming videos',
            'canonical' => url()->current(),
            'robots' => 'index, follow'
        ];
        $breadcrumbs = [
            ['name' => 'Main', 'url' => '/'],
            ['name' => 'Boost us', 'url' => null]
        ];
        return view('content.web.boost-us.index', compact('seo', 'breadcrumbs'));
    }

    /**
     * Отображение страницы политики конфиденциальности.
     */
    public function privacyPolicy()
    {
        $seo = [
            'title' => 'Privacy policy No Comment Games - protecting your privacy',
            'description' => 'Read the No Comment Games Privacy Policy to understand how we collect, use, and protect your personal information while you enjoy our content. Your privacy matters to us.',
            'keywords' => 'No Comment Games privacy policy, personal information security, data protection, privacy terms, gaming privacy policy, user data usage, privacy rights, personal data No Comment Games',
            'canonical' => url()->current(),
            'robots' => 'index, follow'
        ];
        $breadcrumbs = [
            ['name' => 'Main', 'url' => '/'],
            ['name' => 'Privacy policy', 'url' => null]
        ];
        return view('content.web.privacy-policy.index', compact('seo', 'breadcrumbs'));
    }

    /**
     * Отображение страницы условий использования.
     */
    public function termsOfUse()
    {
        $seo = [
            'title' => 'Terms of use No Comment Games - understand our rules and your rights',
            'description' => 'Familiarize yourself with the Terms of Use for No Comment Games to ensure a great experience on our platform. Learn about your rights and responsibilities when you use our services and content.',
            'keywords' => 'No Comment Games terms of use, user responsibilities, user rights, usage rules, gaming terms and conditions, service terms, platform rules, legal terms No Comment Games, website usage policies',
            'canonical' => url()->current(),
            'robots' => 'index, follow'
        ];
        $breadcrumbs = [
            ['name' => 'Main', 'url' => '/'],
            ['name' => 'Terms of use', 'url' => null]
        ];
        return view('content.web.terms-of-use.index', compact('seo', 'breadcrumbs'));
    }
}