<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Créer un nouvel utilisateur</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    @include('layouts.nav')

    <div class="container mx-auto px-4 py-8 max-w-2xl">
        <h1 class="text-3xl font-bold text-gray-800 mb-6">Créer un nouvel utilisateur</h1>

        <div class="bg-white p-6 rounded-lg shadow">
            @if ($errors->any())
                <div class="bg-red-100 text-red-700 p-4 mb-4 rounded">
                    <strong>Attention !</strong> Veuillez corriger les erreurs ci-dessous :
                    <ul class="mt-2 list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('utilisateurs.store') }}" method="POST" class="space-y-4">
                @csrf

                <!-- Nom complet -->
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Nom complet</label>
                    <input type="text" name="nom" value="{{ old('nom') }}"
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500" required>
                </div>

                <!-- Email -->
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}"
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500" required>
                </div>

                <!-- Mot de passe avec toggle -->
                <div class="relative">
                    <label class="block text-gray-700 font-medium mb-2">Mot de passe</label>
                    <input type="password" id="password" name="password"
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 pr-10" required>
                    <button type="button" onclick="togglePassword()"
                        class="absolute inset-y-0 right-0 px-3 flex items-center text-gray-500">
                        <span id="toggleIcon">👁️</span>
                    </button>
                </div>

                <!-- Téléphone -->
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Téléphone</label>
                    <input type="text" name="telephone" value="{{ old('telephone') }}"
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                </div>

                <!-- Adresse -->
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Adresse</label>
                    <input type="text" name="adresse" value="{{ old('adresse') }}"
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                </div>

                <!-- Rôle -->
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Rôle</label>
                    <select name="role"
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500" required>
                        <option value="">-- Sélectionner un rôle --</option>
                        <option value="Admin" {{ old('role') == 'Admin' ? 'selected' : '' }}>Admin</option>
                        <option value="Vulgarisateur" {{ old('role') == 'Vulgarisateur' ? 'selected' : '' }}>Vulgarisateur</option>
                    </select>
                </div>

                <!-- Accès -->
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Accès</label>
                    <input type="text" name="acces" value="{{ old('acces') }}"
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                </div>

                <!-- Boutons -->
                <div class="flex justify-end space-x-4 mt-6">
                    <a href="{{ route('utilisateurs.index') }}"
                       class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-4 py-2 rounded-lg transition">
                        Annuler
                    </a>
                    <button type="submit"
                        class="bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded-lg font-semibold transition">
                        Enregistrer
                    </button>
                </div>
            </form>
        </div>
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
