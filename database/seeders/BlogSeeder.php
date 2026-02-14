<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Category;
use Illuminate\Database\Seeder;

class BlogSeeder extends Seeder
{
    public function run(): void
    {
        $technologie = Category::create([
            'name' => 'Technologie',
            'slug' => 'technologie',
            'description' => 'Articles sur les dernières avancées technologiques',
        ]);

        $culture = Category::create([
            'name' => 'Culture',
            'slug' => 'culture',
            'description' => 'Actualités et analyses culturelles',
        ]);

        Article::create([
            'title' => 'Bienvenue sur notre plateforme de blog',
            'slug' => 'bienvenue-plateforme-blog',
            'content' => "Bienvenue sur notre plateforme de blogging ! Ce premier article vous présente les fonctionnalités de notre application.\n\nVous pouvez créer des articles, les organiser par catégories, et les publier ou les garder en brouillon. L'interface est simple et ergonomique, conçue avec Laravel et Tailwind CSS.\n\nN'hésitez pas à explorer les différentes sections et à créer vos propres contenus !",
            'excerpt' => 'Découvrez les fonctionnalités de notre plateforme de blogging.',
            'category_id' => $technologie->id,
            'is_published' => true,
            'published_at' => now(),
        ]);

        Article::create([
            'title' => 'Introduction à Laravel',
            'slug' => 'introduction-laravel',
            'content' => "Laravel est un framework PHP élégant et puissant pour le développement d'applications web.\n\nIl suit l'architecture MVC (Model-View-Controller) et offre de nombreuses fonctionnalités out-of-the-box : le routage, l'ORM Eloquent, les migrations, la validation des formulaires, et bien plus encore.\n\nLaravel favorise les bonnes pratiques et une syntaxe expressive qui rend le code agréable à écrire et à maintenir.",
            'excerpt' => 'Découvrez le framework PHP Laravel et son écosystème.',
            'category_id' => $technologie->id,
            'is_published' => true,
            'published_at' => now()->subDays(2),
        ]);

        Article::create([
            'title' => 'Article en cours de rédaction',
            'slug' => 'article-brouillon',
            'content' => "Cet article est actuellement en brouillon. Il ne sera visible par les visiteurs qu'une fois publié.",
            'excerpt' => null,
            'category_id' => $culture->id,
            'is_published' => false,
            'published_at' => null,
        ]);
    }
}
