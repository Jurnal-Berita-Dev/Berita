<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Ad;
use App\Models\Post;
use Illuminate\View\View;

class PostController extends Controller
{
    public function show(Post $post): View
    {
        abort_unless(
            $post->status === Post::STATUS_PUBLISHED
                && $post->published_at !== null
                && $post->published_at->lte(now()),
            404
        );

        $sessionKey = "viewed_post_{$post->id}";
        if (! session()->has($sessionKey)) {
            $post->increment('views_count');
            session()->put($sessionKey, true);
        }

        $post->load(['category', 'author', 'editor', 'tags']);

        $inArticleAd = Ad::query()
            ->active()
            ->forPosition(Ad::POSITION_IN_ARTICLE)
            ->first();

        $inArticleAdHtml = $inArticleAd
            ? view('components.ad-slot-inner', ['ad' => $inArticleAd, 'wrapperClass' => 'my-6 not-prose'])->render()
            : null;

        $renderedContent = $post->contentWithInArticleAd($inArticleAdHtml);

        $relatedPosts = Post::query()
            ->published()
            ->where('category_id', $post->category_id)
            ->where('id', '!=', $post->id)
            ->with(['category', 'author'])
            ->latest('published_at')
            ->take(4)
            ->get();

        return view('public.posts.show', compact('post', 'renderedContent', 'relatedPosts'));
    }
}
