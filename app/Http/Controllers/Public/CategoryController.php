<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function show(Category $category): View
    {
        abort_unless($category->is_active, 404);

        $posts = $category->posts()
            ->published()
            ->with(['category', 'author'])
            ->latest('published_at')
            ->paginate(10);

        return view('public.categories.show', compact('category', 'posts'));
    }
}
