@extends('layouts.app')

@section('title', $category->name)

@section('content')
<div class="mb-8">
    <a href="{{ route('blog.index') }}" class="inline-flex items-center text-indigo-600 hover:text-indigo-700 font-medium mb-4">
        ← Retour aux articles
    </a>
    <h1 class="text-3xl font-bold text-slate-900">Articles : {{ $category->name }}</h1>
    @if ($category->description)
        <p class="text-slate-600 mt-2">{{ $category->description }}</p>
    @endif
</div>

<div class="space-y-6">
    @forelse ($articles as $article)
        <article class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 hover:shadow-md transition-shadow">
            <a href="{{ route('blog.show', $article->slug) }}" class="block group">
                <h2 class="text-xl font-semibold text-slate-900 group-hover:text-indigo-600 transition-colors mb-2">
                    {{ $article->title }}
                </h2>
                <p class="text-slate-600 mb-4 line-clamp-2">
                    {{ $article->excerpt ?? Str::limit(strip_tags($article->content), 150) }}
                </p>
                <time class="text-sm text-slate-500" datetime="{{ $article->published_at?->format('Y-m-d') }}">
                    {{ $article->published_at?->translatedFormat('d F Y') }}
                </time>
            </a>
        </article>
    @empty
        <div class="bg-white rounded-xl border border-slate-200 p-12 text-center text-slate-500">
            <p class="text-lg">Aucun article dans cette catégorie.</p>
            <a href="{{ route('blog.index') }}" class="text-indigo-600 hover:text-indigo-700 font-medium mt-4 inline-block">
                Voir tous les articles
            </a>
        </div>
    @endforelse
</div>

@if ($articles->hasPages())
    <div class="mt-8">
        {{ $articles->links() }}
    </div>
@endif

<aside class="mt-12 pt-8 border-t border-slate-200">
    <h3 class="font-semibold text-slate-900 mb-4">Autres catégories</h3>
    <div class="flex flex-wrap gap-2">
        @foreach ($categories as $cat)
            @if ($cat->articles_count > 0)
                <a href="{{ route('blog.category', $cat) }}" class="px-4 py-2 bg-slate-100 text-slate-700 rounded-lg hover:bg-indigo-100 hover:text-indigo-700 font-medium text-sm {{ $cat->id === $category->id ? 'ring-2 ring-indigo-500' : '' }}">
                    {{ $cat->name }}
                </a>
            @endif
        @endforeach
    </div>
</aside>
@endsection
