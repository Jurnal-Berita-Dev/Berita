<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SearchController extends Controller
{
    public function index(Request $request): View
    {
        $query = trim((string) $request->string('q'));
        $categorySlug = trim((string) $request->string('kategori'));

        $posts = Post::query()
            ->published()
            ->with(['category', 'author'])
            ->when($query !== '', function (Builder $builder) use ($query) {
                $builder->where(function (Builder $sub) use ($query) {
                    $sub->where('title', 'like', "%{$query}%")
                        ->orWhere('excerpt', 'like', "%{$query}%")
                        ->orWhere('content', 'like', "%{$query}%");
                });
            })
            ->when($categorySlug !== '', function (Builder $builder) use ($categorySlug) {
                $builder->whereHas('category', fn (Builder $cat) => $cat->where('slug', $categorySlug));
            })
            ->latest('published_at')
            ->paginate(10)
            ->withQueryString();

        return view('public.search.index', compact('posts', 'query', 'categorySlug'));
    }

    public function suggest(Request $request): JsonResponse
    {
        $query = trim((string) $request->string('q'));

        if (mb_strlen($query) < 2) {
            return response()->json(['items' => []]);
        }

        $items = Post::query()
            ->published()
            ->with('category:id,name,slug,color')
            ->where(function (Builder $sub) use ($query) {
                $sub->where('title', 'like', "%{$query}%")
                    ->orWhere('excerpt', 'like', "%{$query}%")
                    ->orWhere('content', 'like', "%{$query}%");
            })
            ->latest('published_at')
            ->take(5)
            ->get()
            ->map(fn (Post $post) => [
                'title' => $post->title,
                'url' => route('posts.show', $post->slug),
                'category' => $post->category?->name,
                'published_at' => $post->published_at?->translatedFormat('d M Y'),
            ]);

        return response()->json(['items' => $items]);
    }
}
