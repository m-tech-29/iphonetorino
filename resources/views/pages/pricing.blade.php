@extends('layouts.app')

@php
$breadcrumbs = [
    ['name' => 'Home', 'url' => route('home')],
    ['name' => 'Prezzi', 'url' => route('pricing')],
];
@endphp

@section('content')
<section class="py-12 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h1 class="section-title">Prezzi Riparazione iPhone Torino</h1>
            <p class="section-subtitle">Listino prezzi trasparente. Nessuna sorpresa. Diagnosi sempre gratuita.</p>
            <div class="inline-flex items-center gap-2 bg-green-50 text-green-700 border border-green-200 rounded-full px-4 py-2 text-sm font-medium mt-4">
                ✅ Tutti i prezzi includono garanzia 12 mesi
            </div>
        </div>

        {{-- Service pricing tables --}}
        @foreach($services as $service)
        <div class="bg-white rounded-xl shadow-md border border-gray-100 mb-8 overflow-hidden">
            <div class="bg-blue-700 text-white px-6 py-4 flex items-center gap-3">
                <span class="text-2xl">{{ $service['icon'] }}</span>
                <h2 class="text-xl font-bold">{{ $service['title'] }}</h2>
                <span class="ml-auto text-blue-200 text-sm">da {{ $service['price_from'] }}€</span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="bg-blue-50 text-blue-700 text-xs uppercase tracking-wide">
                            <th class="text-left py-3 px-6 font-semibold">Modello iPhone</th>
                            <th class="text-right py-3 px-6 font-semibold">Prezzo</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($service['pricing'] as $i => $price)
                        <tr class="{{ $i % 2 === 0 ? '' : 'bg-gray-50' }} border-b border-gray-50">
                            <td class="py-3 px-6 font-medium text-gray-800">{{ $price['model'] }}</td>
                            <td class="py-3 px-6 text-right font-bold text-blue-700 text-base">
                                {{ $price['price'] === 0 ? 'Gratuita' : $price['price'] . '€' }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="px-6 py-4 border-t border-gray-100">
                <a href="{{ route('services.show', $service['slug']) }}" class="text-blue-700 hover:underline text-sm font-medium">
                    Scopri tutto su {{ $service['title'] }} →
                </a>
            </div>
        </div>
        @endforeach

        <div class="bg-amber-50 border border-amber-200 rounded-xl p-6 text-center mt-4">
            <p class="text-amber-800 font-medium">* I prezzi indicati sono orientativi. Il prezzo definitivo viene sempre comunicato dopo la diagnosi gratuita, prima di procedere con la riparazione.</p>
        </div>
    </div>
</section>

<section class="py-12 bg-blue-700 text-white">
    <div class="container mx-auto px-4 text-center">
        <h2 class="text-2xl font-bold mb-4">Preventivo Gratuito</h2>
        <p class="text-blue-100 mb-6">Non sei sicuro del prezzo? Contattaci per un preventivo gratuito e senza impegno.</p>
        <div class="flex gap-4 justify-center flex-wrap">
            <a href="tel:+393515022219" class="bg-white text-blue-700 font-bold px-6 py-3 rounded-lg hover:bg-blue-50 transition-colors">📞 351 502 2219</a>
            <a href="{{ route('quote') }}" class="bg-amber-400 text-blue-900 font-bold px-6 py-3 rounded-lg hover:bg-amber-300 transition-colors">Richiedi Preventivo Online</a>
        </div>
    </div>
</section>
@endsection
