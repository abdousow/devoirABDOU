@extends('layouts.app')

@section('title', $article->title)

@section('content')
<article class="max-w-3xl mx-auto">
    <a href="{{ route('blog.index') }}" class="inline-flex items-center text-indigo-600 hover:text-indigo-700 font-medium mb-6">
        ← Retour aux articles
    </a>

    <header class="mb-8">
        <span class="inline-block px-3 py-1 bg-indigo-100 text-indigo-700 text-sm font-medium rounded-full mb-4">
            {{ $article->category->name }}
        </span>
        <h1 class="text-4xl font-bold text-slate-900 mb-4">{{ $article->title }}</h1>
        <time class="text-slate-500" datetime="{{ $article->published_at?->format('Y-m-d') }}">
            Publié le {{ $article->published_at?->translatedFormat('d F Y') }}
        </time>
    </header>

    <div class="prose prose-slate prose-lg max-w-none bg-white rounded-xl shadow-sm border border-slate-200 p-8">
        {!! nl2br(e($article->content)) !!}
    </div>

    @if ($article->excerpt)
        <p class="mt-6 text-slate-600 italic">{{ $article->excerpt }}</p>
    @endif
</article>

<aside class="max-w-3xl mx-auto mt-12 pt-8 border-t border-slate-200">
    <h3 class="font-semibold text-slate-900 mb-4">Autres catégories</h3>
    <div class="flex flex-wrap gap-2">
        @foreach ($categories as $category)
            @if ($category->articles_count > 0 && $category->id !== $article->category_id)
                <a href="{{ route('blog.category', $category) }}" class="px-4 py-2 bg-slate-100 text-slate-700 rounded-lg hover:bg-indigo-100 hover:text-indigo-700 font-medium text-sm">
                    {{ $category->name }}
                </a>
            @endif
        @endforeach
    </div>
</aside>
@endsection
