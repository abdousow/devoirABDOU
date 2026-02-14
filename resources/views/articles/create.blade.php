@extends('layouts.app')

@section('title', 'Nouvel article')

@section('content')
<div class="max-w-3xl">
    <a href="{{ route('articles.index') }}" class="inline-flex items-center text-indigo-600 hover:text-indigo-700 font-medium mb-6">
        ← Retour aux articles
    </a>

    <h1 class="text-3xl font-bold text-slate-900 mb-8">Nouvel article</h1>

    <form action="{{ route('articles.store') }}" method="POST" class="bg-white rounded-xl shadow-sm border border-slate-200 p-8">
        @csrf

        <div class="space-y-6">
            <div>
                <label for="title" class="block text-sm font-medium text-slate-700 mb-2">Titre *</label>
                <input type="text" name="title" id="title" value="{{ old('title') }}" required
                    class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                    placeholder="Titre de l'article">
            </div>

            <div>
                <label for="slug" class="block text-sm font-medium text-slate-700 mb-2">Slug (optionnel)</label>
                <input type="text" name="slug" id="slug" value="{{ old('slug') }}"
                    class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                    placeholder="Généré automatiquement depuis le titre">
            </div>

            <div>
                <label for="category_id" class="block text-sm font-medium text-slate-700 mb-2">Catégorie *</label>
                <select name="category_id" id="category_id" required
                    class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                    <option value="">Sélectionnez une catégorie</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="excerpt" class="block text-sm font-medium text-slate-700 mb-2">Extrait (optionnel)</label>
                <textarea name="excerpt" id="excerpt" rows="2"
                    class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                    placeholder="Courte description pour les listes d'articles">{{ old('excerpt') }}</textarea>
            </div>

            <div>
                <label for="content" class="block text-sm font-medium text-slate-700 mb-2">Contenu *</label>
                <textarea name="content" id="content" rows="12" required
                    class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                    placeholder="Contenu de l'article">{{ old('content') }}</textarea>
            </div>

            <div class="flex items-center">
                <input type="checkbox" name="is_published" id="is_published" value="1" {{ old('is_published') ? 'checked' : '' }}
                    class="w-4 h-4 text-indigo-600 border-slate-300 rounded focus:ring-indigo-500">
                <label for="is_published" class="ml-2 text-sm font-medium text-slate-700">Publier immédiatement</label>
            </div>
        </div>

        <div class="mt-8 flex gap-4">
            <button type="submit" class="px-6 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 font-medium">
                Enregistrer
            </button>
            <a href="{{ route('articles.index') }}" class="px-6 py-2 bg-slate-200 text-slate-700 rounded-lg hover:bg-slate-300 font-medium">
                Annuler
            </a>
        </div>
    </form>
</div>
@endsection
