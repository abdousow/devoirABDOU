<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Plateforme de Blog') - {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700" rel="stylesheet" />
    <style>
        body { font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif; }
    </style>
</head>
<body class="bg-slate-50 text-slate-900 min-h-screen antialiased">
    <nav class="bg-white border-b border-slate-200 shadow-sm">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center gap-8">
                    <a href="{{ route('blog.index') }}" class="text-xl font-bold text-indigo-600 hover:text-indigo-700">
                        {{ config('app.name') }}
                    </a>
                    <div class="hidden md:flex gap-6">
                        <a href="{{ route('blog.index') }}" class="text-slate-600 hover:text-slate-900 font-medium">Articles</a>
                        <a href="{{ route('categories.index') }}" class="text-slate-600 hover:text-slate-900 font-medium">Catégories</a>
                        <a href="{{ route('articles.index') }}" class="text-slate-600 hover:text-slate-900 font-medium">Gestion</a>
                    </div>
                </div>
                <div class="flex items-center gap-4">
                    <a href="{{ route('articles.create') }}" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 font-medium text-sm">
                        Nouvel article
                    </a>
                    <a href="{{ route('categories.create') }}" class="px-4 py-2 bg-slate-200 text-slate-700 rounded-lg hover:bg-slate-300 font-medium text-sm">
                        Nouvelle catégorie
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <main class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @if (session('success'))
            <div class="mb-6 p-4 bg-emerald-100 border border-emerald-200 text-emerald-800 rounded-lg">
                {{ session('success') }}
            </div>
        @endif
        @if (session('error'))
            <div class="mb-6 p-4 bg-red-100 border border-red-200 text-red-800 rounded-lg">
                {{ session('error') }}
            </div>
        @endif
        @if ($errors->any())
            <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-lg">
                <p class="font-medium text-red-800 mb-2">Veuillez corriger les erreurs suivantes :</p>
                <ul class="list-disc list-inside text-red-700 text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="border-t border-slate-200 mt-16 py-6 text-center text-slate-500 text-sm">
        <p>Plateforme de blogging &copy; {{ date('Y') }} - Laravel {{ app()->version() }}</p>
    </footer>
</body>
</html>
