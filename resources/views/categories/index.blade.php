@extends('layouts.app')

@section('title', 'Catégories')

@section('content')
<div class="flex justify-between items-center mb-8">
    <h1 class="text-3xl font-bold text-slate-900">Catégories</h1>
    <a href="{{ route('categories.create') }}" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 font-medium">
        Nouvelle catégorie
    </a>
</div>

<div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
    <table class="min-w-full divide-y divide-slate-200">
        <thead class="bg-slate-50">
            <tr>
                <th class="px-6 py-4 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Nom</th>
                <th class="px-6 py-4 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Slug</th>
                <th class="px-6 py-4 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Articles</th>
                <th class="px-6 py-4 text-right text-xs font-semibold text-slate-600 uppercase tracking-wider">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-200">
            @forelse ($categories as $category)
                <tr class="hover:bg-slate-50">
                    <td class="px-6 py-4">
                        <span class="font-medium text-slate-900">{{ $category->name }}</span>
                    </td>
                    <td class="px-6 py-4 text-slate-600">{{ $category->slug }}</td>
                    <td class="px-6 py-4">
                        <a href="{{ route('blog.category', $category) }}" class="text-indigo-600 hover:text-indigo-700 font-medium">
                            {{ $category->articles_count }} article(s)
                        </a>
                    </td>
                    <td class="px-6 py-4 text-right space-x-2">
                        <a href="{{ route('categories.edit', $category) }}" class="inline-flex px-3 py-1.5 bg-slate-100 text-slate-700 rounded-lg hover:bg-slate-200 text-sm font-medium">
                            Modifier
                        </a>
                        <form action="{{ route('categories.destroy', $category) }}" method="POST" class="inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette catégorie ?');">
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
                    <td colspan="4" class="px-6 py-12 text-center text-slate-500">
                        Aucune catégorie. <a href="{{ route('categories.create') }}" class="text-indigo-600 hover:text-indigo-700 font-medium">Créer une catégorie</a>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if ($categories->hasPages())
    <div class="mt-6">
        {{ $categories->links() }}
    </div>
@endif
@endsection
