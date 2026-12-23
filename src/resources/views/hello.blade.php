<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog des Lauréats — Hello World</title>
</head>
<body class="bg-slate-50 text-slate-900 min-h-screen antialiased">
    <main class="max-w-4xl mx-auto px-4 py-12">
        <div class="bg-white border border-slate-200 rounded-2xl shadow-sm p-8 space-y-6">
            <div class="border-b border-slate-100 pb-6">
                <h1 class="text-3xl font-bold">
                    Blog des Lauréats — Hello World
                </h1>
                <p class="mt-2 text-sm text-slate-600">
                    Vérification de PHP et Laravel.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="p-4 rounded-xl border bg-slate-50">
                    <p class="text-sm text-slate-500">Runtime PHP</p>
                    <p class="text-lg font-bold">PHP {{ $phpVersion }}</p>
                </div>

                <div class="p-4 rounded-xl border bg-slate-50">
                    <p class="text-sm text-slate-500">Framework</p>
                    <p class="text-lg font-bold">Laravel {{ $laravelVersion }}</p>
                </div>
            </div>
        </div>
    </main>
</body>
</html>
