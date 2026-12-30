<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog des Lauréats</title>
</head>
<body>
    <h1>Blog des Lauréats</h1>

    <h2>Nos articles</h2>

    @forelse ($articles as $article)
        <article>
            <h3>{{ $article->title }}</h3>
            <p>{{ $article->excerpt }}</p>
            <a href="{{ route('articles.show', $article->id) }}">
                Lire l'article
            </a>
        </article>
    @empty
        <p>Aucun article publié.</p>
    @endforelse
</body>
</html>