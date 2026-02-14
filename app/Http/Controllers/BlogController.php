<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BlogController extends Controller
{
    /**
     * Display the list of published articles.
     */
    public function index(Request $request): View
    {
        $articles = Article::published()
            ->with('category')
            ->orderByDesc('published_at')
            ->paginate(6);

        $categories = Category::withCount(['articles' => function ($query) {
            $query->where('is_published', true);
        }])->orderBy('name')->get();

        return view('blog.index', compact('articles', 'categories'));
    }

    /**
     * Display the specified article.
     */
    public function show(string $slug): View
    {
        $article = Article::published()->where('slug', $slug)->firstOrFail();

        $article->load('category');
        $categories = Category::withCount(['articles' => function ($query) {
            $query->where('is_published', true);
        }])->orderBy('name')->get();

        return view('blog.show', compact('article', 'categories'));
    }

    /**
     * Display articles by category.
     */
    public function category(Category $category): View
    {
        $articles = Article::published()
            ->where('category_id', $category->id)
            ->orderByDesc('published_at')
            ->paginate(6);

        $categories = Category::withCount(['articles' => function ($query) {
            $query->where('is_published', true);
        }])->orderBy('name')->get();

        return view('blog.category', compact('articles', 'category', 'categories'));
    }
}
