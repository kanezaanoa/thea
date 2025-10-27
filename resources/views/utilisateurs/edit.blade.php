<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier Utilisateur</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
@include('layouts.nav')

<div class="container mx-auto px-4 py-8">
    <div class="max-w-2xl mx-auto bg-white rounded-lg shadow p-6">
        <h1 class="text-2xl font-bold text-gray-800 mb-6">Modifier l’Utilisateur</h1>

        <form action="{{ route('utilisateurs.update', $utilisateur) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="space-y-4">
                <div>
                    <label for="nom" class="block text-sm font-medium text-gray-700 mb-2">Nom</label>
                    <input type="text" name="nom" id="nom" value="{{ old('nom', $utilisateur->nom) }}" required class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-green-500">
                    @error('nom') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                    <input type="email" name="email" id="email" value="{{ old('email', $utilisateur->email) }}" required class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-green-500">
                    @error('email') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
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


                <div>
                    <label for="telephone" class="block text-sm font-medium text-gray-700 mb-2">Téléphone</label>
                    <input type="text" name="telephone" id="telephone" value="{{ old('telephone', $utilisateur->telephone) }}" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-green-500">
                </div>

                <div>
                    <label for="adresse" class="block text-sm font-medium text-gray-700 mb-2">Adresse</label>
                    <input type="text" name="adresse" id="adresse" value="{{ old('adresse', $utilisateur->adresse) }}" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-green-500">
                </div>

                <div>
                    <label for="role" class="block text-sm font-medium text-gray-700 mb-2">Rôle</label>
                    <select name="role" id="role" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-green-500">
                        <option value="Admin" {{ $utilisateur->role == 'Admin' ? 'selected' : '' }}>Admin</option>
                        <option value="Vulgarisateur" {{ $utilisateur->role == 'Vulgarisateur' ? 'selected' : '' }}>Vulgarisateur</option>
                    </select>
                </div>

                <div>
                    <label for="acces" class="block text-sm font-medium text-gray-700 mb-2">Accès</label>
                    <input type="text" name="acces" id="acces" value="{{ old('acces', $utilisateur->acces) }}" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-green-500">
                </div>
            </div>

            <div class="mt-6 flex justify-end space-x-3">
                <a href="{{ route('utilisateurs.index') }}" class="px-6 py-2 border rounded-lg text-gray-700 hover:bg-gray-50">Annuler</a>
                <button type="submit" class="px-6 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg">Mettre à jour</button>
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
