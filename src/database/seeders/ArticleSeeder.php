<?php

namespace Database\Seeders;

use App\Models\Article;
use Illuminate\Database\Seeder;

class ArticleSeeder extends Seeder
{
    public function run(): void
    {
        $articles = [
            [
                'title' => 'Introduction au développement web',
                'slug' => 'introduction-developpement-web',
                'excerpt' => 'Découvrir le développement web.',
                'content' => 'Le développement web permet de créer des sites et applications.',
                'author_name' => 'Solaiman Chatt',
                'reading_time' => 3,
                'is_published' => true,
                'published_at' => now(),
            ],
            [
                'title' => 'Découvrir Laravel',
                'slug' => 'decouvrir-laravel',
                'excerpt' => 'Introduction au framework Laravel.',
                'content' => 'Laravel facilite le développement des applications web.',
                'author_name' => 'Ahmed',
                'reading_time' => 4,
                'is_published' => true,
                'published_at' => now(),
            ],
            [
                'title' => 'Comprendre MySQL',
                'slug' => 'comprendre-mysql',
                'excerpt' => 'Découvrir les bases de données.',
                'content' => 'MySQL est un système de gestion de base de données.',
                'author_name' => 'Sara',
                'reading_time' => 3,
                'is_published' => true,
                'published_at' => now(),
            ],
            [
                'title' => 'Introduction à PHP',
                'slug' => 'introduction-php',
                'excerpt' => 'Découvrir le langage PHP.',
                'content' => 'PHP est utilisé pour développer des applications web.',
                'author_name' => 'Youssef',
                'reading_time' => 2,
                'is_published' => true,
                'published_at' => now(),
            ],
            [
                'title' => 'Découvrir JavaScript',
                'slug' => 'decouvrir-javascript',
                'excerpt' => 'Introduction à JavaScript.',
                'content' => 'JavaScript permet de rendre les pages web interactives.',
                'author_name' => 'Karim',
                'reading_time' => 3,
                'is_published' => true,
                'published_at' => now(),
            ],
            [
                'title' => 'Apprendre Tailwind CSS',
                'slug' => 'apprendre-tailwind-css',
                'excerpt' => 'Découvrir Tailwind CSS.',
                'content' => 'Tailwind CSS facilite la création des interfaces.',
                'author_name' => 'Sara',
                'reading_time' => 3,
                'is_published' => false,
                'published_at' => null,
            ],
        ];

        foreach ($articles as $article) {
            Article::query()->updateOrCreate(
                ['slug' => $article['slug']],
                $article
            );
        }
    }
}