
<div class="print:hidden">
        @include('layouts.nav')
    </div>
@extends('layouts.app')

@section('content')
@php
    // Initialisation sécurisée des variables pour éviter les erreurs
    $queryParcelle = $queryParcelle ?? request('parcelle');
    $queryPeriode = $queryPeriode ?? request('periode');
    $annee = $annee ?? request('annee');
@endphp

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Performance OTB - Design Officiel</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            .print\:hidden, nav, header, button, form { display: none !important; }
            body { background-color: white !important; padding: 0; margin: 0; }
            .container-print { width: 100% !important; max-width: none !important; padding: 0 !important; }
            .shadow-custom { shadow: none !important; border: 1px solid #ddd !important; }
            * { -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
        }

        .badge-rate {
            border: 2px solid #f87171;
            background-color: #fee2e2;
            color: #991b1b;
            border-radius: 9999px;
            padding: 4px 12px;
            font-weight: 900;
            display: inline-block;
        }

        .badge-rate-success {
            border: 2px solid #34d399;
            background-color: #d1fae5;
            color: #065f46;
        }
    </style>
</head>
<body class="bg-gray-100 font-sans">

    <div class="p-4 md:p-8 container-print max-w-5xl mx-auto bg-white min-h-screen shadow-2xl shadow-custom">

        <div class="flex justify-between items-start border-b-4 border-green-800 pb-6 mb-8">
            <div class="flex items-center gap-5">
                <img src="{{ asset('images/otb_logo.jpg') }}" alt="Logo OTB" class="h-24 w-24 object-contain">
                <div>
                    <h1 class="text-3xl font-black text-green-900 uppercase leading-none">Office du Thé du Burundi</h1>
                    <h2 class="text-xl font-bold text-gray-700 mt-2">Rapport de Performance (Rendement)</h2>
                    <p class="text-green-700 italic font-medium">Exploitation : {{ $queryParcelle ?: 'Toutes Parcelles' }}</p>
                </div>
            </div>
            <div class="text-right">
                <div class="mb-4">
                    <p class="text-sm font-bold text-gray-500 uppercase">Date :</p>
                    <p class="text-2xl font-black text-gray-900">{{ date('d/01/2026') }}</p>
                </div>
                <p class="text-xs font-bold text-gray-600 uppercase">Établi par : <span class="text-green-800">{{ Auth::user()->nom }}</span></p>
                <p class="text-[10px] font-black text-green-700 uppercase">{{ Auth::user()->role }} / ADMIN</p>
            </div>
        </div>

        <div class="print:hidden bg-gray-50 p-4 rounded-xl mb-8 border border-gray-200 flex flex-wrap gap-4 items-end">
            <form method="GET" action="{{ route('rapports.performance') }}" class="flex flex-wrap gap-4 w-full">
                <div class="flex-1">
                    <label class="block text-[10px] font-black uppercase text-gray-400 mb-1 pl-1">Site / Parcelle</label>
                    <input type="text" name="parcelle" value="{{ $queryParcelle }}" class="w-full border-2 border-gray-200 rounded-lg px-3 py-2 focus:border-green-600 outline-none font-bold">
                </div>
                <div class="w-32">
                    <label class="block text-[10px] font-black uppercase text-gray-400 mb-1 pl-1">Année</label>
                    <select name="annee" class="w-full border-2 border-gray-200 rounded-lg px-3 py-2 font-bold outline-none">
                        <option value="">Toutes</option>
                        @foreach($annees as $a)
                            <option value="{{ $a }}" {{ $annee == $a ? 'selected' : '' }}>{{ $a }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex gap-2">
                    <button type="submit" class="bg-green-800 text-white font-black px-6 py-2 rounded-lg hover:bg-green-900 transition-colors uppercase text-sm">Filtrer</button>
                    <button type="button" onclick="window.print()" class="bg-gray-800 text-white font-black px-6 py-2 rounded-lg hover:bg-black transition-colors uppercase text-sm">Imprimer</button>
                </div>
            </form>
        </div>

        <div class="rounded-t-3xl overflow-hidden border-x-2 border-t-2 border-black shadow-lg">
            <table class="w-full border-collapse">
                <thead>
                    <tr class="bg-green-900 text-white">
                        <th class="px-4 py-4 text-left border-r border-green-800 text-xs font-black uppercase">Parcelle / Site</th>
                        <th class="px-4 py-4 text-left border-r border-green-800 text-xs font-black uppercase">Période</th>
                        <th class="px-4 py-4 text-right border-r border-green-800 text-xs font-black uppercase italic text-gray-300">Superficie (ha)</th>
                        <th class="px-4 py-4 text-right border-r border-green-800 text-xs font-black uppercase">Récolte (kg)</th>
                        <th class="px-4 py-4 text-center text-xs font-black uppercase">Rendement (%)</th>
                    </tr>
                </thead>
                <tbody class="text-gray-800 bg-white">
                    @forelse($rendementParcelles as $rp)
                    @php
                        // Calcul d'un taux fictif pour le style si nécessaire (ex: par rapport à un objectif)
                        $taux = ($rendementMoyen > 0) ? ($rp->rendement / $rendementMoyen) * 1 : 0.5;
                    @endphp
                    <tr class="border-b-2 border-gray-100 hover:bg-green-50/50">
                        <td class="px-4 py-5 font-black text-green-900 uppercase border-r border-gray-100">{{ $rp->nom }}</td>
                        <td class="px-4 py-5 text-sm font-bold italic text-gray-500 border-r border-gray-100">{{ $rp->periode_nom }}</td>
                        <td class="px-4 py-5 text-right font-black border-r border-gray-100">{{ number_format($rp->superficie, 2) }}</td>
                        <td class="px-4 py-5 text-right font-black text-green-700 border-r border-gray-100">
                            {{ number_format($rp->total_recolte, 0, ',', ' ') }}
                        </td>
                        <td class="px-4 py-5 text-center">
                            <span class="badge-rate {{ $rp->rendement >= $rendementMoyen ? 'badge-rate-success' : '' }}">
                                {{ number_format($rp->rendement, 2) }}%
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="py-10 text-center font-black text-red-500 uppercase tracking-widest">Aucune donnée disponible</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-16 grid grid-cols-2 gap-20">
            <div class="text-left">
                <h3 class="font-black uppercase underline decoration-2 underline-offset-4 text-sm mb-4">Validé par la Direction</h3>
                <p class="font-black text-xl mb-1">{{ Auth::user()->nom }}</p>
                <div class="w-48 border-t border-dotted border-gray-400 mt-12 mb-2"></div>
                <p class="text-[10px] font-bold text-gray-400 uppercase italic">{{ Auth::user()->role }} / ADMIN</p>
            </div>

            <div class="text-right">
                <h3 class="font-black uppercase underline decoration-2 underline-offset-4 text-sm mb-4">Sceau de l'Office du Thé du Burundi</h3>
                <div class="h-32 flex items-end justify-end">
                    <div class="w-64 border-t border-dotted border-gray-400"></div>
                </div>
            </div>
        </div>

        <div class="mt-20 pt-4 border-t border-gray-100 text-center">
            <p class="text-[10px] font-bold text-gray-400 italic">
                Certifié conforme - Base de données OTB Centrale - Année Agricole Courante
            </p>
        </div>

    </div>

</body>
</html>
@endsection
