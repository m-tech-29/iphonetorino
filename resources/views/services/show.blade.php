@extends('layouts.app')

@php
$breadcrumbs = [
    ['name' => 'Home', 'url' => route('home')],
    ['name' => 'Servizi', 'url' => route('services.index')],
    ['name' => $service['title'], 'url' => route('services.show', $service['slug'])],
];
@endphp

@section('content')
<article>
    {{-- Hero --}}
    <section class="bg-gradient-to-r from-blue-800 to-blue-700 text-white py-12">
        <div class="container mx-auto px-4">
            <div class="max-w-3xl">
                <div class="text-5xl mb-4">{{ $service['icon'] }}</div>
                <h1 class="text-3xl md:text-4xl font-extrabold mb-4">{{ $service['h1'] }}</h1>
                <p class="text-xl text-blue-100 mb-6">{{ $service['meta_description'] }}</p>
                <div class="flex flex-wrap gap-3">
                    <a href="tel:+390110000000" class="btn-primary">📞 Chiama Ora</a>
                    <a href="https://wa.me/393330000000?text=Ciao,%20ho%20bisogno%20di%20{{ urlencode($service['title']) }}" target="_blank" class="btn-whatsapp">💬 WhatsApp</a>
                    <a href="{{ route('quote') }}" class="bg-white/20 hover:bg-white/30 text-white font-semibold px-6 py-3 rounded-lg transition-colors">Preventivo Gratuito</a>
                </div>
            </div>
        </div>
    </section>

    <div class="container mx-auto px-4 py-12">
        <div class="grid lg:grid-cols-3 gap-8">

            {{-- Main content --}}
            <div class="lg:col-span-2 space-y-8">

                {{-- Content --}}
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-8">
                    <div class="prose max-w-none text-gray-700 leading-relaxed">
                        {!! nl2br(e($service['content'])) !!}
                    </div>
                </div>

                {{-- Callout: guida batteria gonfia --}}
                @if($service['slug'] === 'sostituzione-batteria-iphone')
                <div class="bg-amber-50 border border-amber-200 rounded-xl p-6">
                    <p class="text-amber-700 font-medium">
                        <span aria-hidden="true">⚠️</span> La batteria è gonfia o lo schermo si solleva? Leggi la nostra guida:
                        <a href="/blog/batteria-gonfia-iphone-13-schermo-sollevato" class="text-amber-800 underline hover:text-amber-900 font-semibold">Batteria gonfia iPhone 13 e schermo sollevato: cosa fare subito</a>
                    </p>
                </div>
                @endif

                {{-- Pricing --}}
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-8">
                    <h2 class="text-2xl font-bold text-gray-900 mb-6">💰 Prezzi {{ $service['title'] }} per Modello</h2>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="bg-blue-50 text-blue-700">
                                    <th class="text-left py-3 px-4 rounded-l-lg font-semibold">Modello iPhone</th>
                                    <th class="text-right py-3 px-4 rounded-r-lg font-semibold">Prezzo</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($service['pricing'] as $i => $price)
                                <tr class="{{ $i % 2 === 0 ? 'bg-white' : 'bg-gray-50' }} border-b border-gray-100">
                                    <td class="py-3 px-4 font-medium text-gray-800">{{ $price['model'] }}</td>
                                    <td class="py-3 px-4 text-right font-bold text-blue-700">
                                        {{ $price['price'] === 0 ? 'Gratuita' : $price['price'] . '€' }}
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <p class="text-sm text-gray-500 mt-4">* Prezzi indicativi. Il prezzo definitivo viene comunicato dopo la diagnosi gratuita.</p>
                </div>

                {{-- FAQ --}}
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-8">
                    <h2 class="text-2xl font-bold text-gray-900 mb-6">❓ Domande Frequenti</h2>
                    <div class="space-y-4" x-data="{open: null}">
                        @foreach($service['faq'] as $i => $faq)
                        <div class="border border-gray-200 rounded-lg overflow-hidden">
                            <button @click="open = open === {{ $i }} ? null : {{ $i }}"
                                    class="w-full text-left px-5 py-4 flex items-center justify-between font-semibold text-gray-900 hover:bg-gray-50 transition-colors">
                                <span>{{ $faq['q'] }}</span>
                                <svg class="w-4 h-4 text-gray-400 transition-transform shrink-0" :class="open === {{ $i }} ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </button>
                            <div x-show="open === {{ $i }}" x-cloak class="px-5 pb-4 text-gray-600 border-t border-gray-100 pt-4">
                                {{ $faq['a'] }}
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                {{-- Related --}}
                @if(count($relatedServices) > 0)
                <div>
                    <h2 class="text-2xl font-bold text-gray-900 mb-6">Altri Servizi</h2>
                    <div class="grid sm:grid-cols-2 gap-4">
                        @foreach(array_slice($relatedServices, 0, 4) as $related)
                        <a href="{{ route('services.show', $related['slug']) }}" class="service-card block text-sm">
                            <div class="text-2xl mb-2">{{ $related['icon'] }}</div>
                            <div class="font-semibold text-gray-900">{{ $related['title'] }}</div>
                            <div class="text-blue-700 mt-1">da {{ $related['price_from'] }}€</div>
                        </a>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>

            {{-- Sidebar --}}
            <aside class="space-y-6">
                {{-- CTA Card --}}
                <div class="bg-blue-700 text-white rounded-xl p-6">
                    <h3 class="text-lg font-bold mb-4">Prenota la Riparazione</h3>
                    <p class="text-blue-100 text-sm mb-4">Diagnosi gratuita. Preventivo trasparente. Intervento in giornata.</p>
                    <div class="space-y-3">
                        <a href="tel:+390110000000" class="flex items-center gap-2 bg-white text-blue-700 hover:bg-blue-50 font-bold px-4 py-3 rounded-lg transition-colors w-full justify-center">
                            📞 011 000 0000
                        </a>
                        <a href="https://wa.me/393330000000?text=Ciao,%20vorrei%20informazioni%20su%20{{ urlencode($service['title']) }}" target="_blank" class="flex items-center gap-2 bg-green-500 hover:bg-green-400 text-white font-bold px-4 py-3 rounded-lg transition-colors w-full justify-center">
                            💬 WhatsApp
                        </a>
                    </div>
                </div>

                {{-- Trust --}}
                <div class="bg-gray-50 rounded-xl p-6 border border-gray-200">
                    <h3 class="font-bold text-gray-900 mb-4">Perché Sceglierci</h3>
                    <ul class="space-y-3 text-sm text-gray-600">
                        <li class="flex items-center gap-2">✅ <span>Tecnici certificati</span></li>
                        <li class="flex items-center gap-2">✅ <span>Ricambi di alta qualità</span></li>
                        <li class="flex items-center gap-2">✅ <span>Garanzia 12 mesi</span></li>
                        <li class="flex items-center gap-2">✅ <span>Dati sempre al sicuro</span></li>
                        <li class="flex items-center gap-2">✅ <span>Prezzi trasparenti</span></li>
                        <li class="flex items-center gap-2">✅ <span>Intervento in 30 minuti</span></li>
                    </ul>
                </div>

                {{-- Hours --}}
                <div class="bg-white rounded-xl p-6 border border-gray-200">
                    <h3 class="font-bold text-gray-900 mb-4">🕐 Orari</h3>
                    <div class="space-y-2 text-sm text-gray-600">
                        <div class="flex justify-between"><span>Lun - Ven</span><strong>9:00 - 19:00</strong></div>
                        <div class="flex justify-between"><span>Sabato</span><strong>9:00 - 17:00</strong></div>
                        <div class="flex justify-between"><span>Domenica</span><span class="text-gray-400">Chiuso</span></div>
                    </div>
                    <div class="mt-4 text-sm text-gray-600 flex items-start gap-2">
                        <span>📍</span>
                        <span>Via Roma 1, Torino</span>
                    </div>
                </div>

                {{-- Price badge --}}
                <div class="bg-amber-50 border border-amber-200 rounded-xl p-6">
                    <div class="text-center">
                        <div class="text-sm text-amber-700 font-medium mb-1">A partire da</div>
                        <div class="text-4xl font-extrabold text-amber-600">{{ $service['price_from'] }}€</div>
                        <div class="text-sm text-amber-700 mt-1">Diagnosi sempre gratuita</div>
                    </div>
                </div>
            </aside>
        </div>
    </div>
</article>
@endsection
