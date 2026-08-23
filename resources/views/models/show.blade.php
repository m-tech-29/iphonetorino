@extends('layouts.app')

@php
$breadcrumbs = [
    ['name' => 'Home', 'url' => route('home')],
    ['name' => 'Modelli iPhone', 'url' => route('models.index')],
    ['name' => $model['title'], 'url' => route('models.show', $model['slug'])],
];
@endphp

@section('content')
<section class="bg-gradient-to-r from-blue-800 to-blue-700 text-white py-12">
    <div class="container mx-auto px-4">
        <div class="max-w-3xl">
            <div class="text-5xl mb-4">📱</div>
            <h1 class="text-3xl md:text-4xl font-extrabold mb-4">{{ $model['h1'] }}</h1>
            <p class="text-xl text-blue-100 mb-6">{{ $model['intro'] }}</p>
            <div class="flex flex-wrap gap-3">
                <a href="tel:+393515022219" class="btn-primary">📞 Chiama Ora</a>
                <a href="https://wa.me/393515022219" target="_blank" class="btn-whatsapp">💬 WhatsApp</a>
            </div>
        </div>
    </div>
</section>

<div class="container mx-auto px-4 py-12">
    <div class="grid lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2 space-y-8">

            {{-- Specs --}}
            <div class="bg-blue-50 border border-blue-200 rounded-xl p-6">
                <h2 class="text-lg font-bold text-blue-900 mb-2">ℹ️ Caratteristiche {{ $model['title'] }}</h2>
                <p class="text-blue-800">{{ $model['specs'] }}</p>
            </div>

            {{-- Callout: guida batteria gonfia --}}
            @if($model['slug'] === 'riparazione-iphone-13')
            <div class="bg-amber-50 border border-amber-200 rounded-xl p-6">
                <p class="text-amber-700 font-medium">
                    <span aria-hidden="true">⚠️</span> La batteria è gonfia o lo schermo si solleva? Leggi la nostra guida:
                    <a href="/blog/batteria-gonfia-iphone-13-schermo-sollevato" class="text-amber-800 underline hover:text-amber-900 font-semibold">Batteria gonfia iPhone 13 e schermo sollevato: cosa fare subito</a>
                </p>
            </div>
            @endif

            {{-- Repairs Pricing --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-8">
                <h2 class="text-2xl font-bold text-gray-900 mb-6">💰 Prezzi Riparazione {{ $model['title'] }}</h2>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="bg-blue-50 text-blue-700">
                                <th class="text-left py-3 px-4 rounded-l-lg font-semibold">Tipo di Riparazione</th>
                                <th class="text-center py-3 px-4 font-semibold">Tempo</th>
                                <th class="text-right py-3 px-4 rounded-r-lg font-semibold">Prezzo</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($model['repairs'] as $i => $repair)
                            <tr class="{{ $i % 2 === 0 ? 'bg-white' : 'bg-gray-50' }} border-b border-gray-100">
                                <td class="py-3 px-4 font-medium text-gray-800">{{ $repair['name'] }}</td>
                                <td class="py-3 px-4 text-center text-gray-500">{{ $repair['time'] }}</td>
                                <td class="py-3 px-4 text-right font-bold text-blue-700">{{ $repair['price'] }}€</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <p class="text-sm text-gray-500 mt-4">* Prezzi indicativi. Diagnosi gratuita prima di ogni intervento.</p>
            </div>

            {{-- Why us --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-8">
                <h2 class="text-2xl font-bold text-gray-900 mb-6">Perché scegliere iPhone Torino per la tua riparazione?</h2>
                <div class="grid sm:grid-cols-2 gap-4">
                    @foreach([
                        ['icon' => '⚡', 'title' => 'Velocità', 'desc' => 'La maggior parte delle riparazioni completate in 30-60 minuti'],
                        ['icon' => '🛡️', 'title' => 'Garanzia', 'desc' => '12 mesi di garanzia su ogni ricambio installato'],
                        ['icon' => '💰', 'title' => 'Prezzi Giusti', 'desc' => 'Preventivo gratuito, nessuna sorpresa al momento del pagamento'],
                        ['icon' => '🔒', 'title' => 'Dati Sicuri', 'desc' => 'Le riparazioni hardware non richiedono accesso ai tuoi dati'],
                    ] as $item)
                    <div class="flex gap-3">
                        <span class="text-2xl">{{ $item['icon'] }}</span>
                        <div>
                            <div class="font-semibold text-gray-900">{{ $item['title'] }}</div>
                            <div class="text-sm text-gray-600">{{ $item['desc'] }}</div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- Other models --}}
            <div>
                <h2 class="text-xl font-bold text-gray-900 mb-4">Altri Modelli iPhone</h2>
                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-3">
                    @foreach($allModels as $other)
                    @if($other['slug'] !== $model['slug'])
                    <a href="{{ route('models.show', $other['slug']) }}"
                       class="bg-gray-50 hover:bg-blue-50 border border-gray-200 hover:border-blue-300 rounded-lg p-3 text-center text-sm font-medium text-gray-700 hover:text-blue-700 transition-all">
                        {{ $other['title'] }}
                    </a>
                    @endif
                    @endforeach
                </div>
            </div>
        </div>

        <aside class="space-y-6">
            <div class="bg-blue-700 text-white rounded-xl p-6">
                <h3 class="text-lg font-bold mb-4">Prenota la Riparazione</h3>
                <p class="text-blue-100 text-sm mb-4">Intervento rapido. Garanzia 12 mesi. Dati al sicuro.</p>
                <div class="space-y-3">
                    <a href="tel:+393515022219" class="flex items-center gap-2 bg-white text-blue-700 hover:bg-blue-50 font-bold px-4 py-3 rounded-lg transition-colors w-full justify-center">
                        📞 351 502 2219
                    </a>
                    <a href="https://wa.me/393515022219" target="_blank" class="flex items-center gap-2 bg-green-500 hover:bg-green-400 text-white font-bold px-4 py-3 rounded-lg transition-colors w-full justify-center">
                        💬 WhatsApp
                    </a>
                    <a href="{{ route('quote') }}" class="flex items-center gap-2 bg-white/20 hover:bg-white/30 text-white font-semibold px-4 py-3 rounded-lg transition-colors w-full justify-center">
                        Preventivo Gratuito
                    </a>
                </div>
            </div>

            <div class="bg-white rounded-xl p-6 border border-gray-200">
                <h3 class="font-bold text-gray-900 mb-4">🕐 Orari di Apertura</h3>
                <div class="space-y-2 text-sm text-gray-600">
                    <div class="flex justify-between"><span>Lun - Ven</span><strong>9:00 - 19:00</strong></div>
                    <div class="flex justify-between"><span>Sabato</span><strong>9:00 - 17:00</strong></div>
                    <div class="flex justify-between"><span>Domenica</span><span class="text-gray-400">Chiuso</span></div>
                </div>
            </div>

            <div class="bg-white rounded-xl p-6 border border-gray-200">
                <h3 class="font-bold text-gray-900 mb-4">🔧 Tutti i Servizi Disponibili</h3>
                @foreach($services as $service)
                <a href="{{ route('services.show', $service['slug']) }}"
                   class="flex items-center gap-2 py-2 text-sm text-gray-600 hover:text-blue-700 border-b border-gray-100 last:border-0 transition-colors">
                    <span>{{ $service['icon'] }}</span>
                    <span>{{ $service['title'] }}</span>
                </a>
                @endforeach
            </div>
        </aside>
    </div>
</div>
@endsection
