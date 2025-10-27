<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Mon Application')</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Manifest PWA -->
    <link rel="manifest" href="/manifest.webmanifest">
</head>
<body class="bg-gray-100">

    <!-- Contenu principal -->
    @yield('content')

    <!-- Fichier JS principal -->
    <script type="module" src="/build/assets/app-Bj43h_rG.js"></script>

    <!-- Enregistrement du Service Worker -->
    <script>
        if ('serviceWorker' in navigator) {
            navigator.serviceWorker.register('/service-worker.js')
            .then(() => console.log('Service Worker enregistré ✅'))
            .catch(err => console.log('Erreur Service Worker ❌', err));
        }
    </script>
</body>
</html>
