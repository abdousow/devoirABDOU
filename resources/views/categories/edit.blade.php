@extends('layouts.app')

@section('title', 'Modifier la catégorie')

@section('content')
<div class="max-w-2xl">
    <a href="{{ route('categories.index') }}" class="inline-flex items-center text-indigo-600 hover:text-indigo-700 font-medium mb-6">
        ← Retour aux catégories
    </a>

    <h1 class="text-3xl font-bold text-slate-900 mb-8">Modifier : {{ $category->name }}</h1>

    <form action="{{ route('categories.update', $category) }}" method="POST" class="bg-white rounded-xl shadow-sm border border-slate-200 p-8">
        @csrf
        @method('PUT')

        <div class="space-y-6">
            <div>
                <label for="name" class="block text-sm font-medium text-slate-700 mb-2">Nom *</label>
                <input type="text" name="name" id="name" value="{{ old('name', $category->name) }}" required
                    class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
            </div>

            <div>
                <label for="slug" class="block text-sm font-medium text-slate-700 mb-2">Slug (optionnel)</label>
                <input type="text" name="slug" id="slug" value="{{ old('slug', $category->slug) }}"
                    class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
            </div>

            <div>
                <label for="description" class="block text-sm font-medium text-slate-700 mb-2">Description</label>
                <textarea name="description" id="description" rows="3"
                    class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">{{ old('description', $category->description) }}</textarea>
            </div>
        </div>

        <div class="mt-8 flex gap-4">
            <button type="submit" class="px-6 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 font-medium">
                Enregistrer
            </button>
            <a href="{{ route('categories.index') }}" class="px-6 py-2 bg-slate-200 text-slate-700 rounded-lg hover:bg-slate-300 font-medium">
                Annuler
            </a>
        </div>
    </form>
</div>
@endsection
