<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>{{ $article->title }}</title>
</head>
<body>
    <a href="{{ route('home') }}">Retour à l'accueil</a>

    <h1>{{ $article->title }}</h1>

    <p>{{ $article->excerpt }}</p>

    <hr>

    <div>
        {!! nl2br(e($article->content)) !!}
    </div>

    <p>Publié le : {{ $article->published_at }}</p>
    <p>Auteur : {{ $article->author_name }}</p>
</body>
</html>