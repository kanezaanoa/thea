@extends('layouts.app')

@section('content')
    <div class="p-8 container-print">

        <div class="print-header">
            <div class="flex items-center gap-6">
                <img src="{{ asset('images/otb_logo.jpg') }}" alt="Logo OTB" class="h-28 w-28 object-contain">
                <div>
                    <h1 class="text-4xl font-black text-green-900 uppercase">Office du Thé du Burundi</h1>
                    <p class="text-xl font-bold text-gray-700 italic">
                        État de l'Inventaire des Fertilisants
                        @if(request('query')) - Filtre : "{{ request('query') }}" @endif
                    </p>
                </div>
            </div>
            <div class="text-right border-l-4 border-green-800 pl-4">
                <p class="text-xl font-bold uppercase">Date :</p>
                <p class="text-2xl font-black mb-1">{{ date('d/m/Y') }}</p>
                <div class="mt-2">
                    <p class="text-sm">Établi par : <strong class="uppercase">{{ Auth::user()->nom }}</strong></p>
                    <p class="text-sm font-bold italic text-green-700">Directeur Général / Admin</p>
                </div>
            </div>
        </div>

        <h1 class="text-3xl font-extrabold mb-8 text-gray-800 print:hidden flex items-center gap-3">
            <span class="w-2 h-8 bg-green-700 rounded-full"></span>
            Rapport d'Inventaire (Direction)
        </h1>

        <div class="bg-white p-6 rounded-2xl shadow-xl mb-8 print:hidden border border-gray-200">
            <form method="GET" action="{{ route('rapports.inventaire') }}" class="flex flex-wrap gap-6 items-end">
                <div class="flex-1 min-w-[300px]">
                    <label class="block text-sm font-bold text-gray-700 mb-2 uppercase">Rechercher un fertilisant</label>
                    <input type="text" name="query" value="{{ $query ?? '' }}"
                           class="w-full border-2 border-gray-200 rounded-xl px-4 py-3 focus:border-green-600 outline-none"
                           placeholder="Ex: NPK, Urée, etc...">
                </div>

                <div class="flex gap-3">
                    <button type="submit" class="bg-green-800 text-white px-8 py-3 rounded-xl font-bold hover:bg-green-900 shadow-lg">
                        Filtrer l'inventaire
                    </button>
                    <button type="button" onclick="window.print()" class="bg-blue-700 text-white px-8 py-3 rounded-xl font-bold hover:bg-blue-800 shadow-lg">
                        Imprimer l'État
    </button>

    <div id="printable">
        <table class="min-w-full bg-white border">
            <thead>
                <tr class="bg-gray-200">
                    <th class="px-4 py-2 border">Fertilisant</th>
                    <th class="px-4 py-2 border">Quantité disponible</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($inventaire as $item)
                    <tr class="border-t">
                        <td class="px-4 py-2 border">{{ $item->nom }}</td>
                        <td class="px-4 py-2 border">{{ $item->quantite ?? 0 }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="2" class="px-4 py-2 text-center border">Aucune donnée disponible</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
