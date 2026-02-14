@extends('layouts.app')

@section('title', 'Gestion des articles')

@section('content')
<div class="flex justify-between items-center mb-8">
    <h1 class="text-3xl font-bold text-slate-900">Articles</h1>
    <a href="{{ route('articles.create') }}" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 font-medium">
        Nouvel article
    </a>
</div>

<div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
    <table class="min-w-full divide-y divide-slate-200">
        <thead class="bg-slate-50">
            <tr>
                <th class="px-6 py-4 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Titre</th>
                <th class="px-6 py-4 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Catégorie</th>
                <th class="px-6 py-4 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Statut</th>
                <th class="px-6 py-4 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Date</th>
                <th class="px-6 py-4 text-right text-xs font-semibold text-slate-600 uppercase tracking-wider">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-200">
            @forelse ($articles as $article)
                <tr class="hover:bg-slate-50">
                    <td class="px-6 py-4">
                        <span class="font-medium text-slate-900">{{ $article->title }}</span>
                    </td>
                    <td class="px-6 py-4">
                        <a href="{{ route('blog.category', $article->category) }}" class="text-indigo-600 hover:text-indigo-700">
                            {{ $article->category->name }}
                        </a>
                    </td>
                    <td class="px-6 py-4">
                        @if ($article->is_published)
                            <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-100 text-emerald-800">
                                Publié
                            </span>
                        @else
                            <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-medium bg-amber-100 text-amber-800">
                                Brouillon
                            </span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-slate-600 text-sm">
                        {{ $article->updated_at->translatedFormat('d/m/Y H:i') }}
                    </td>
                    <td class="px-6 py-4 text-right space-x-2">
                        @if ($article->is_published)
                            <a href="{{ route('blog.show', $article->slug) }}" target="_blank" class="inline-flex px-3 py-1.5 bg-slate-100 text-slate-700 rounded-lg hover:bg-slate-200 text-sm font-medium">
                                Voir
                            </a>
                        @endif
                        <a href="{{ route('articles.edit', $article) }}" class="inline-flex px-3 py-1.5 bg-slate-100 text-slate-700 rounded-lg hover:bg-slate-200 text-sm font-medium">
                            Modifier
                        </a>
                        <form action="{{ route('articles.destroy', $article) }}" method="POST" class="inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cet article ?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="inline-flex px-3 py-1.5 bg-red-100 text-red-700 rounded-lg hover:bg-red-200 text-sm font-medium">
                                Supprimer
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="px-6 py-12 text-center text-slate-500">
                        Aucun article. <a href="{{ route('articles.create') }}" class="text-indigo-600 hover:text-indigo-700 font-medium">Créer un article</a>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if ($articles->hasPages())
    <div class="mt-6">
        {{ $articles->links() }}
    </div>
@endif
@endsection
