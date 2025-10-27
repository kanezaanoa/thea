<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion | Système de gestion</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">

    <div class="w-full max-w-md bg-white shadow-xl rounded-2xl p-8">
        <h2 class="text-2xl font-bold text-center text-gray-800 mb-6">🔐 Connexion</h2>

        <!-- Message d’erreur -->
        @if ($errors->any())
            <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
                <ul class="text-sm list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('login.post') }}">

            @csrf

            <div class="mb-4">
                <label for="email" class="block text-gray-700 font-medium mb-1">Adresse e-mail</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}"
                       required autofocus
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring focus:ring-blue-200 focus:border-blue-400">
            </div>

          <div class="relative">
                    <label class="block text-gray-700 font-medium mb-2">Mot de passe</label>
                    <input type="password" id="password" name="password"
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 pr-10" required>
                    <button type="button" onclick="togglePassword()"
                        class="absolute inset-y-0 right-0 px-3 flex items-center text-gray-500">
                        <span id="toggleIcon">👁️</span>
                    </button>
                </div>
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center">
                    <input type="checkbox" id="remember" name="remember" class="mr-2">
                    <label for="remember" class="text-gray-600 text-sm">Se souvenir de moi</label>
                </div>
            </div>

            <button type="submit"
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 rounded-lg transition duration-200">
                Se connecter
            </button>
        </form>

        <p class="text-center text-gray-600 text-sm mt-4">
            © {{ date('Y') }} — Système de gestion | Tous droits réservés.
        </p>
    </div>
    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const icon = document.getElementById('toggleIcon');
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                icon.textContent = '🙈'; // Change l'icône
            } else {
                passwordInput.type = 'password';
                icon.textContent = '👁️';
            }
        }
    </script>

</body>
</html>
