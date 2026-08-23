@extends('layouts.app')

@php
$breadcrumbs = [
    ['name' => 'Home', 'url' => route('home')],
    ['name' => 'Zone di Torino', 'url' => route('zones.index')],
    ['name' => $zone['title'], 'url' => route('zones.show', $zone['slug'])],
];
@endphp

@section('content')
<section class="bg-gradient-to-r from-blue-800 to-blue-700 text-white py-12">
    <div class="container mx-auto px-4 max-w-3xl">
        <div class="text-4xl mb-4">📍</div>
        <h1 class="text-3xl md:text-4xl font-extrabold mb-4">{{ $zone['h1'] }}</h1>
        <p class="text-xl text-blue-100 mb-4">{{ $zone['meta_description'] }}</p>
        <div class="flex flex-wrap gap-2 mb-6">
            @foreach($zone['areas'] as $area)
            <span class="bg-white/20 text-white text-sm px-3 py-1 rounded-full">{{ $area }}</span>
            @endforeach
        </div>
        <div class="flex flex-wrap gap-3">
            <a href="tel:+393515022219" class="btn-primary">📞 Chiama Ora</a>
            <a href="https://wa.me/393515022219" target="_blank" class="btn-whatsapp">💬 WhatsApp</a>
        </div>
    </div>
</section>

<div class="container mx-auto px-4 py-12">
    <div class="grid lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2 space-y-8">
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-8">
                <div class="prose max-w-none text-gray-700 leading-relaxed text-lg">
                    {!! nl2br(e($zone['content'])) !!}
                </div>
            </div>

            {{-- Services available --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-8">
                <h2 class="text-2xl font-bold text-gray-900 mb-6">Servizi disponibili nella tua zona</h2>
                <div class="grid sm:grid-cols-2 gap-4">
                    @foreach($services as $service)
                    <a href="{{ route('services.show', $service['slug']) }}"
                       class="flex items-center gap-3 p-3 rounded-lg hover:bg-blue-50 border border-gray-100 hover:border-blue-200 transition-all group">
                        <span class="text-2xl">{{ $service['icon'] }}</span>
                        <div>
                            <div class="font-semibold text-gray-900 group-hover:text-blue-700 text-sm">{{ $service['title'] }}</div>
                            <div class="text-xs text-blue-700">da {{ $service['price_from'] }}€</div>
                        </div>
                    </a>
                    @endforeach
                </div>
            </div>

            {{-- Other zones --}}
            <div>
                <h2 class="text-xl font-bold text-gray-900 mb-4">Altre Zone di Torino</h2>
                <div class="grid sm:grid-cols-2 gap-3">
                    @foreach($allZones as $other)
                    @if($other['slug'] !== $zone['slug'])
                    <a href="{{ route('zones.show', $other['slug']) }}"
                       class="flex items-center gap-2 p-3 bg-gray-50 hover:bg-blue-50 border border-gray-200 rounded-lg text-sm text-gray-700 hover:text-blue-700 transition-all">
                        📍 {{ $other['title'] }}
                    </a>
                    @endif
                    @endforeach
                </div>
            </div>
        </div>

        <aside class="space-y-6">
            <div class="bg-blue-700 text-white rounded-xl p-6">
                <h3 class="text-lg font-bold mb-2">Vieni da noi!</h3>
                <p class="text-blue-100 text-sm mb-4">Raggiungiamo clienti da tutta Torino. Vieni senza appuntamento.</p>
                <div class="space-y-3">
                    <a href="tel:+393515022219" class="flex items-center gap-2 bg-white text-blue-700 font-bold px-4 py-3 rounded-lg w-full justify-center">
                        📞 351 502 2219
                    </a>
                    <a href="https://wa.me/393515022219" target="_blank" class="flex items-center gap-2 bg-green-500 text-white font-bold px-4 py-3 rounded-lg w-full justify-center">
                        💬 WhatsApp
                    </a>
                </div>
            </div>
            <div class="bg-white rounded-xl p-6 border border-gray-200">
                <h3 class="font-bold text-gray-900 mb-4">📍 Indirizzo</h3>
                <p class="text-gray-600 text-sm">Via Roma 1, Torino, TO 10100</p>
                <h3 class="font-bold text-gray-900 mt-4 mb-2">🕐 Orari</h3>
                <div class="text-sm text-gray-600 space-y-1">
                    <div class="flex justify-between"><span>Lun - Ven</span><strong>9:00 - 19:00</strong></div>
                    <div class="flex justify-between"><span>Sabato</span><strong>9:00 - 17:00</strong></div>
                </div>
            </div>
        </aside>
    </div>
</div>
@endsection
