<nav class="bg-green-700 shadow-lg">
    <div class="container mx-auto px-4">
        <div class="flex justify-between items-center py-4">

            <!-- Logo et liens -->
<div class="flex items-center space-x-8">
    <a href="{{ route('dashboard') }}" class="flex items-center text-white text-2xl font-bold">
        <img src="{{ asset('images/otb_logo.jpg') }}" alt="OTB Logo" class="h-10 w-10 mr-2">
        Gestion de Thé
    </a>

                <div class="hidden md:flex space-x-4">
                    <!-- Dashboard accessible à tous -->
                    <a href="{{ route('dashboard') }}" class="text-white hover:bg-green-600 px-3 py-2 rounded transition">
                        Tableau de Bord
                    </a>

                    @if(auth()->check() && strtolower(trim(Auth::user()->role)) === 'admin')
                        <!-- Liens Admin -->
                        <a href="{{ route('productions.index') }}" class="text-white hover:bg-green-600 px-3 py-2 rounded transition">
                            Productions
                        </a>
                        <a href="{{ route('utilisateurs.index') }}" class="text-white hover:bg-green-600 px-3 py-2 rounded transition">
                            Utilisateurs
                        </a>
                        <a href="{{ route('rapports.index') }}" class="text-white hover:bg-green-600 px-3 py-2 rounded transition">
                            Rapports
                        </a>

                    @elseif(auth()->check() && strtolower(trim(Auth::user()->role)) === 'vulgarisateur')
                        <!-- Liens Vulgarisateur -->
                        <a href="{{ route('parcelles.index') }}" class="text-white hover:bg-green-600 px-3 py-2 rounded transition">
                            Parcelles
                        </a>
                        <a href="{{ route('fertilisants.index') }}" class="text-white hover:bg-green-600 px-3 py-2 rounded transition">
                            Fertilisants
                        </a>
                        <a href="{{ route('categories.index') }}" class="text-white hover:bg-green-600 px-3 py-2 rounded transition">
                            Catégories
                        </a>
                        <a href="{{ route('periodes.index') }}" class="text-white hover:bg-green-600 px-3 py-2 rounded transition">
                            Périodes
                        </a>
                        <a href="{{ route('rapports.index') }}" class="text-white hover:bg-green-600 px-3 py-2 rounded transition">
                            Rapports
                        </a>
                    @endif
                </div>
            </div>

            <!-- Section utilisateur -->
            <div class="flex items-center space-x-4">
                <div class="text-white text-sm text-right">
                    <p class="font-semibold">{{ Auth::user()->nom }}</p>
                    <p class="text-gray-200 text-xs italic">{{ Auth::user()->role }}</p>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded transition">
                        Déconnexion
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>
