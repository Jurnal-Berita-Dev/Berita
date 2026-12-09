<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Page;
use App\Models\Post;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function index(): Response
    {
        $categories = Category::query()->active()->ordered()->get();
        $pages = Page::query()->active()->ordered()->get();
        $posts = Post::query()->published()->latest('published_at')->take(200)->get();

        $xml = view('public.sitemap', compact('categories', 'pages', 'posts'))->render();

        return response($xml, 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
        ]);
    }
}
