<!-- resources/views/welcome.blade.php -->
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Accueil - Gestion de Thé</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center h-screen">
    <div class="text-center">
        <h1 class="text-4xl font-bold text-green-700 mb-4">🍃 Gestion de Thé</h1>
        <a href="{{ route('login') }}" class="bg-green-600 text-white px-6 py-3 rounded hover:bg-green-700 transition">
            Se connecter
        </a>
    </div>
</body>
</html>

