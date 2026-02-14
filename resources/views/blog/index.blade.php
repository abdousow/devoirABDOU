@extends('layouts.app')

@section('title', 'Accueil')

@section('content')
<div class="flex flex-col lg:flex-row gap-8">
    <div class="lg:w-3/4">
        <h1 class="text-3xl font-bold text-slate-900 mb-8">Derniers articles</h1>

        @forelse ($articles as $article)
            <article class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 mb-6 hover:shadow-md transition-shadow">
                <a href="{{ route('blog.show', $article->slug) }}" class="block group">
                    <span class="inline-block px-3 py-1 bg-indigo-100 text-indigo-700 text-xs font-medium rounded-full mb-3">
                        {{ $article->category->name }}
                    </span>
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
                <p class="text-lg">Aucun article publié pour le moment.</p>
            </div>
        @endforelse

        @if ($articles->hasPages())
            <div class="mt-8">
                {{ $articles->links() }}
            </div>
        @endif
    </div>

    <aside class="lg:w-1/4">
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 sticky top-8">
            <h3 class="font-semibold text-slate-900 mb-4">Catégories</h3>
            <ul class="space-y-2">
                <li>
                    <a href="{{ route('blog.index') }}" class="text-slate-600 hover:text-indigo-600 font-medium">
                        Toutes les catégories
                    </a>
                </li>
                @foreach ($categories as $category)
                    @if ($category->articles_count > 0)
                        <li>
                            <a href="{{ route('blog.category', $category) }}" class="text-slate-600 hover:text-indigo-600 font-medium flex justify-between">
                                <span>{{ $category->name }}</span>
                                <span class="text-slate-400 text-sm">{{ $category->articles_count }}</span>
                            </a>
                        </li>
                    @endif
                @endforeach
            </ul>
        </div>
    </aside>
</div>
@endsection
