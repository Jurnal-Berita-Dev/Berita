<?php

namespace App\Providers;

use App\Models\Category;
use App\Models\Page;
use App\Models\Post;
use App\Models\SiteSetting;
use App\Models\Tag;
use Carbon\Carbon;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Carbon::setLocale('id');

        View::composer(['layouts.app', 'components.sidebar', 'public.*'], function ($view) {
            if (! Schema::hasTable('site_settings')) {
                return;
            }

            $shared = once(function () {
                return [
                    'siteSettings' => SiteSetting::query()->first(),
                    'navCategories' => Category::query()->active()->ordered()->get(),
                    'headerPages' => Page::query()->active()->where('show_in_header', true)->ordered()->get(),
                    'footerPages' => Page::query()->active()->where('show_in_footer', true)->ordered()->get(),
                    'breakingPosts' => Post::query()
                        ->published()
                        ->breaking()
                        ->latest('published_at')
                        ->take(6)
                        ->get(['id', 'title', 'slug', 'published_at']),
                    'popularPosts' => Post::query()
                        ->published()
                        ->with('category:id,name,slug,color')
                        ->orderByDesc('views_count')
                        ->take(5)
                        ->get(),
                    'popularTags' => Tag::query()
                        ->withCount(['posts' => fn ($q) => $q->published()])
                        ->orderByDesc('posts_count')
                        ->take(10)
                        ->get()
                        ->filter(fn (Tag $tag) => $tag->posts_count > 0),
                ];
            });

            $view->with($shared);
        });
    }
}
