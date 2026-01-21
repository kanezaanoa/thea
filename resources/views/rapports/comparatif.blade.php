@extends('layouts.app')
<div class="print:hidden">
        @include('layouts.nav')
    </div>
@section('content')
<style>
    @media print {
        .print\:hidden, nav, header, form, button {
            display: none !important;
        }
        body {
            background-color: white !important;
            font-size: 14pt !important;
            color: black !important;
            margin: 0;
            padding: 0;
        }
        .container-print {
            padding: 0 !important;
            width: 100% !important;
        }
        .print-header {
            display: flex !important;
            justify-content: space-between;
            align-items: center;
            border-bottom: 5px solid #064e3b;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        th {
            background-color: #064e3b !important;
            color: white !important;
            font-size: 15pt !important;
            font-weight: 900 !important;
            text-transform: uppercase;
            padding: 15px 10px !important;
            border: 2px solid #000 !important;
            -webkit-print-color-adjust: exact;
        }
        td {
            border: 1px solid #444 !important;
            padding: 12px 10px !important;
        }
        tr:nth-child(even) {
            background-color: #f3f4f6 !important;
        }
        .footer-signature {
            display: flex !important;
            justify-content: space-between;
            margin-top: 60px;
        }
        * {
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
    }
    .print-header, .footer-signature { display: none; }
</style>

<div class="p-8 container-print">

    {{-- EN-TÊTE VERSION IMPRIMABLE --}}
    <div class="print-header">
        <div class="flex items-center gap-6">
            <img src="{{ asset('images/otb_logo.jpg') }}" alt="Logo OTB" class="h-28 w-28 object-contain">
            <div>
                <h1 class="text-4xl font-black text-green-900 uppercase leading-none">Office du Thé du Burundi</h1>
                <p class="text-2xl font-bold text-gray-700 mt-2">Rapport Comparatif (Prévision vs Récolte)</p>
                <p class="text-lg italic text-green-700">Exploitation : {{ request('query') ?? 'Toutes Parcelles' }}</p>
            </div>
        </div>

        <div class="text-right border-l-4 border-green-800 pl-4">
            <p class="text-xl font-bold uppercase">DATE :</p>
            <p class="text-2xl font-black mb-1">{{ date('d/m/Y') }}</p>

            <div class="mt-2">
                {{-- PROTECTION : On affiche uniquement l'ADMIN --}}
                <p class="text-sm">Établi par : <strong class="uppercase text-green-900">{{ Auth::user()->nom }}</strong></p>
                <p class="text-sm font-bold italic text-gray-700 uppercase">Directeur Général / Admin</p>
            </div>
        </div>
    </div>

    <h1 class="text-3xl font-extrabold mb-8 text-gray-800 print:hidden flex items-center gap-3">
        <span class="w-2 h-8 bg-green-700 rounded-full"></span>
        Rapport Comparatif
    </h1>

    {{-- FORMULAIRE DE FILTRE (CACHÉ À L'IMPRESSION) --}}
    <div class="bg-white p-6 rounded-2xl shadow-xl mb-8 print:hidden border border-gray-200">
        <form method="GET" action="{{ route('rapports.comparatif') }}" class="flex flex-wrap gap-6 items-end">
            <div class="flex-1 min-w-[300px]">
                <label class="block text-sm font-bold text-gray-700 mb-2 uppercase">Rechercher</label>
                <input type="text" name="query" value="{{ request('query') }}"
                       class="w-full border-2 border-gray-200 rounded-xl px-4 py-3 focus:border-green-600 outline-none"
                       placeholder="Ex: Teza, Tora, Saison...">
            </div>

            <div class="w-48">
                <label class="block text-sm font-bold text-gray-700 mb-2 uppercase">Année Agricole</label>
                <select name="annee" class="w-full border-2 border-gray-200 rounded-xl px-4 py-3 bg-white outline-none">
                    <option value="">Toutes</option>
                    @foreach($annees as $a)
                        <option value="{{ $a }}" {{ request('annee') == $a ? 'selected' : '' }}>{{ $a }}</option>
                    @endforeach
                </select>
            </div>

            <div class="flex gap-3">
                <button type="submit" class="bg-green-800 text-white px-8 py-3 rounded-xl font-bold hover:bg-green-900 shadow-lg transition-all active:scale-95">
                    Rechercher
                </button>
                <button type="button" onclick="window.print()" class="bg-blue-700 text-white px-8 py-3 rounded-xl font-bold hover:bg-blue-800 shadow-lg">
                    Imprimer
                </button>
            </div>
        </form>
    </div>

    {{-- TABLEAU DES DONNÉES --}}
    <div class="bg-white shadow-2xl rounded-3xl overflow-hidden border-2 border-gray-800">
        <table class="min-w-full border-collapse">
            <thead>
                <tr class="bg-green-900 text-white text-center">
                    <th class="px-4 py-5 border-2 border-black">Parcelle / Site</th>
                    <th class="px-4 py-5 border-2 border-black">Période</th>
                    <th class="px-4 py-5 border-2 border-black">Catégorie</th>
                    <th class="px-4 py-5 border-2 border-black">Prévision (Kg)</th>
                    <th class="px-4 py-5 border-2 border-black">Récolte (Kg)</th>
                    <th class="px-4 py-5 border-2 border-black">Taux (%)</th>
                </tr>
            </thead>
            <tbody class="text-gray-900">
                @forelse ($comparatifs as $comp)
                    @php
                        // Correction : On utilise quantite pour la prévision et quantiteRecolte pour la récolte
                        $prevue = $comp->quantite ?? 0;
                        $recolte = $comp->quantiteRecolte ?? 0;
                        // Calcul du taux (Récolte / Prévision)
                        $taux = $prevue > 0 ? round(($recolte * 100) / $prevue, 2) : 0;
                    @endphp
                    <tr class="border-b-2 border-gray-200 hover:bg-green-50 transition-colors">
                        <td class="px-4 py-4 font-black text-green-900 uppercase">{{ $comp->parcelle->nom ?? '-' }}</td>
                        <td class="px-4 py-4 font-bold text-gray-700 italic text-sm">{{ $comp->periode->nom ?? '-' }}</td>
                        <td class="px-4 py-4 font-semibold text-gray-600 text-xs">{{ $comp->categorie->nom ?? '-' }}</td>
                        <td class="px-4 py-4 text-right font-mono font-bold">{{ number_format($prevue, 0, ',', ' ') }}</td>
                        <td class="px-4 py-4 text-right font-mono font-black text-green-700">{{ number_format($recolte, 0, ',', ' ') }}</td>
                        <td class="px-6 py-4 text-center">
                                    <span class="inline-block px-4 py-1 rounded-full text-lg font-black {{$taux >= 100 ? 'bg-green-100 text-green-800 border border-green-500' : 'bg-red-100 text-red-800 border border-red-500' }}">
                                        {{ round((($comp->quantite * 100) / $comp->quantiteRecolte) ?? 0, 2) }}%

                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-10 text-center border font-bold text-red-600 uppercase">
                            Aucune donnée comparative disponible.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>


        <div class="footer-signature">
            <div class="text-center">
                <p class="uppercase font-black underline mb-2">NOM DU DIRECTEUR AGRONOMIQUE</p>
                <p class="font-bold uppercase">{{ Auth::user()->nom }}</p>
                <p class="text-gray-400">................................................</p>
            </div>
            <div class="text-center">
                <p class="uppercase font-black underline mb-14">Cachet et Signature DIRECTEUR AGRONOMIQUE</p>
                <p class="text-gray-400">................................................</p>
            </div>
        </div>

        <div class="hidden print:block text-center text-xs mt-12 text-gray-400 border-t pt-4 italic">
            Rapport généré par le système OTB-Gérant - Filtre appliqué : {{ $query ?? 'Aucun' }}
        </div>
    </div>

    <div class="hidden print:block text-center text-[10px] mt-12 text-gray-400 border-t pt-4 italic">
        Certifié conforme par la Direction - Rapport généré par l'Administrateur : {{ Auth::user()->nom }}
    </div>
</div>
@endsection
