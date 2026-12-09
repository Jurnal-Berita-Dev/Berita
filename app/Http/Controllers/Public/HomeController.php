<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Post;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $headlines = Post::query()
            ->published()
            ->headline()
            ->with(['category', 'author'])
            ->latest('published_at')
            ->take(4)
            ->get();

        if ($headlines->isEmpty()) {
            $headlines = Post::query()
                ->published()
                ->with(['category', 'author'])
                ->latest('published_at')
                ->take(4)
                ->get();
        }

        $headlineIds = $headlines->pluck('id');
        $mainHeadline = $headlines->first();
        $subHeadlines = $headlines->slice(1, 3);

        $latestPosts = Post::query()
            ->published()
            ->when($headlineIds->isNotEmpty(), fn ($q) => $q->whereNotIn('id', $headlineIds))
            ->with(['category', 'author'])
            ->latest('published_at')
            ->paginate(6);

        $categoryBlocks = Category::query()
            ->active()
            ->ordered()
            ->take(4)
            ->get()
            ->map(function (Category $category) {
                $category->setRelation(
                    'posts',
                    $category->posts()
                        ->published()
                        ->with(['category', 'author'])
                        ->latest('published_at')
                        ->take(4)
                        ->get()
                );

                return $category;
            })
            ->filter(fn (Category $category) => $category->posts->isNotEmpty());

        return view('public.home', compact(
            'mainHeadline',
            'subHeadlines',
            'latestPosts',
            'categoryBlocks'
        ));
    }
}
