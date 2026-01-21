<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rapport de Production - OTB</title>
    <script src="https://cdn.tailwindcss.com"></script>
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

        .print-header, .footer-signature {
            display: none;
        }
    </style>
</head>
<body class="bg-gray-100 font-sans">

    <div class="print:hidden">
        @include('layouts.nav')
    </div>

    @extends('layouts.app')

    @section('content')
    <div class="p-8 container-print">

        <div class="print-header">
            <div class="flex items-center gap-6">
                <img src="{{ asset('images/otb_logo.jpg') }}" alt="Logo OTB" class="h-28 w-28 object-contain">
                <div>
                    <h1 class="text-4xl font-black text-green-900 uppercase">Office du Thé du Burundi</h1>
                    <p class="text-xl font-bold text-gray-700 italic">
                        Rapport de Production
                        @if(request('query')) - Filtre : "{{ request('query') }}" @endif
                        @if(request('annee')) (Année {{ request('annee') }}) @endif
                    </p>
                </div>
            </div>
            <div class="text-right border-l-4 border-green-800 pl-4">
                <p class="text-lg font-bold">DATE : {{ date('d/m/Y') }}</p>
                <p class="text-sm">Établi par : <strong>{{ Auth::user()->nom }}</strong></p>
                <p class="text-xs italic text-gray-600">({{ Auth::user()->role }})</p>
            </div>
        </div>

        <h1 class="text-3xl font-extrabold mb-8 text-gray-800 print:hidden flex items-center gap-3">
            <span class="w-2 h-8 bg-green-700 rounded-full"></span>
            Rapport de Production
        </h1>

        <div class="bg-white p-6 rounded-2xl shadow-xl mb-8 print:hidden border border-gray-200">
            <form method="GET" action="{{ route('rapports.production') }}" class="flex flex-wrap gap-6 items-end">
                <div class="flex-1 min-w-[300px]">
                    <label class="block text-sm font-bold text-gray-700 mb-2 uppercase">Rechercher (Parcelle, Catégorie, Période)</label>
                    <input type="text" name="query" value="{{ request('query') }}"
                           class="w-full border-2 border-gray-200 rounded-xl px-4 py-3 focus:border-green-600 outline-none"
                           placeholder="Ex: Ijenda, Grande Saison, etc...">
                </div>

                <div class="w-48">
                    <label class="block text-sm font-bold text-gray-700 mb-2 uppercase">Année</label>
                    <select name="annee" class="w-full border-2 border-gray-200 rounded-xl px-4 py-3 bg-white outline-none">
                        <option value="">Toutes</option>
                        @foreach($annees as $a)
                            <option value="{{ $a }}" {{ request('annee') == $a ? 'selected' : '' }}>{{ $a }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="flex gap-3">
                    <button type="submit" class="bg-green-800 text-white px-8 py-3 rounded-xl font-bold hover:bg-green-900 shadow-lg">
                        Rechercher
                    </button>
                    <button type="button" onclick="window.print()" class="bg-blue-700 text-white px-8 py-3 rounded-xl font-bold hover:bg-blue-800 shadow-lg">
                        Imprimer PDF
                    </button>
                </div>
            </form>
        </div>

        <div id="printable" class="bg-white shadow-2xl rounded-3xl overflow-hidden border-2 border-gray-800">
            <table class="min-w-full border-collapse">
                <thead>
                    <tr class="bg-green-900 text-white">
                        <th class="px-6 py-5 text-left border-2 border-black">Période</th>
                        <th class="px-6 py-5 text-left border-2 border-black">Catégorie</th>
                        <th class="px-6 py-5 text-left border-2 border-black">Parcelle</th>
                        <th class="px-6 py-5 text-right border-2 border-black">Quantité récoltée</th>
                    </tr>
                </thead>
                <tbody class="text-gray-900">
                    @forelse ($productions as $p)
                        <tr class="border-b-2 border-gray-200 hover:bg-green-50 transition-colors">
                            <td class="px-6 py-4 font-black text-gray-900 uppercase">{{ $p->periode->nom ?? '-' }}</td>
                            <td class="px-6 py-4 italic font-semibold">{{ $p->categorie->nom ?? '-' }}</td>
                            <td class="px-6 py-4 font-bold text-green-900">{{ $p->parcelle->nom ?? '-' }}</td>
                            <td class="px-6 py-4 text-right font-mono text-xl font-black">
                                {{ number_format($p->quantiteRecolte, 0, ',', ' ') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-10 text-center border font-bold text-red-600">
                                Aucune production trouvée pour les critères sélectionnés.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="footer-signature">
            <div class="text-center">
                <p class="uppercase font-black underline mb-2">NOM DU  DIRECTEUR AGONOMIQUE</p>
                <p class="font-bold uppercase">{{ Auth::user()->nom }}</p>

                <p class="text-gray-400">................................................</p>
            </div>
            <div class="text-center">
                <p class="uppercase font-black underline mb-14">Cachet et Signature DIRECTEUR AGRONOMIQUE</p>
                <p class="text-gray-400">................................................</p>
            </div>
        </div>

        <div class="hidden print:block text-center text-xs mt-12 text-gray-400 border-t pt-4 italic">
            Rapport généré par le système OTB-Gérant - Filtre appliqué : {{ request('query') ?? 'Aucun' }}
        </div>
    </div>
    @endsection

</body>
</html>
