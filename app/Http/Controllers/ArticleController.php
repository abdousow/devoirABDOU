<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreArticleRequest;
use App\Models\Article;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ArticleController extends Controller
{
    /**
     * Display a listing of the articles (including drafts).
     */
    public function index(): View
    {
        $articles = Article::with('category')
            ->orderByDesc('updated_at')
            ->paginate(10);

        return view('articles.index', compact('articles'));
    }

    /**
     * Show the form for creating a new article.
     */
    public function create(): View
    {
        $categories = Category::orderBy('name')->get();

        return view('articles.create', compact('categories'));
    }

    /**
     * Store a newly created article.
     */
    public function store(StoreArticleRequest $request): RedirectResponse
    {
        $data = $request->validated();
        if (empty($data['slug'])) {
            $data['slug'] = Str::slug($data['title']);
        }
        $data['is_published'] = $request->boolean('is_published');
        if ($data['is_published']) {
            $data['published_at'] = now();
        }

        Article::create($data);

        $message = $data['is_published']
            ? 'Article publié avec succès.'
            : 'Brouillon enregistré avec succès.';

        return redirect()->route('articles.index')->with('success', $message);
    }

    /**
     * Show the form for editing the specified article.
     */
    public function edit(Article $article): View
    {
        $categories = Category::orderBy('name')->get();

        return view('articles.edit', compact('article', 'categories'));
    }

    /**
     * Update the specified article.
     */
    public function update(StoreArticleRequest $request, Article $article): RedirectResponse
    {
        $data = $request->validated();
        if (empty($data['slug'])) {
            $data['slug'] = Str::slug($data['title']);
        }
        $data['is_published'] = $request->boolean('is_published');
        if ($data['is_published'] && ! $article->is_published) {
            $data['published_at'] = now();
        } elseif (! $data['is_published']) {
            $data['published_at'] = null;
        }

        $article->update($data);

        $message = $data['is_published']
            ? 'Article publié avec succès.'
            : 'Article mis à jour avec succès.';

        return redirect()->route('articles.index')->with('success', $message);
    }

    /**
     * Remove the specified article.
     */
    public function destroy(Article $article): RedirectResponse
    {
        $article->delete();

        return redirect()->route('articles.index')
            ->with('success', 'Article supprimé avec succès.');
    }
}
