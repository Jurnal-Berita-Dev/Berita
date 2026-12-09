<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Tag;
use Illuminate\View\View;

class TagController extends Controller
{
    public function show(Tag $tag): View
    {
        $posts = $tag->posts()
            ->published()
            ->with(['category', 'author'])
            ->latest('published_at')
            ->paginate(10);

        return view('public.tags.show', compact('tag', 'posts'));
    }
}
