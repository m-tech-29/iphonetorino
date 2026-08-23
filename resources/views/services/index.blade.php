@extends('layouts.app')

@php
$breadcrumbs = [
    ['name' => 'Home', 'url' => route('home')],
    ['name' => 'Servizi', 'url' => route('services.index')],
];
@endphp

@section('content')
<section class="py-12 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h1 class="section-title">Servizi di Riparazione iPhone a Torino</h1>
            <p class="section-subtitle">Interventi rapidi e professionali. Garanzia 12 mesi su ogni riparazione.</p>
        </div>
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($services as $service)
            <a href="{{ route('services.show', $service['slug']) }}" class="service-card block">
                <div class="text-5xl mb-4">{{ $service['icon'] }}</div>
                <h2 class="text-xl font-bold text-gray-900 mb-2 group-hover:text-blue-700">{{ $service['title'] }}</h2>
                <p class="text-gray-600 mb-4">{{ $service['short_description'] }}</p>
                <div class="flex items-center justify-between">
                    <span class="text-blue-700 font-semibold">a partire da {{ $service['price_from'] }}€</span>
                    <span class="text-blue-600 font-medium">Scopri →</span>
                </div>
            </a>
            @endforeach
        </div>
    </div>
</section>

<section class="py-16 bg-blue-700 text-white">
    <div class="container mx-auto px-4 text-center">
        <h2 class="text-3xl font-bold mb-4">Non trovi il tuo problema?</h2>
        <p class="text-blue-100 mb-6 text-lg">Contattaci per una diagnosi gratuita. Risolviamo quasi tutti i problemi iPhone.</p>
        <div class="flex gap-4 justify-center flex-wrap">
            <a href="tel:+393515022219" class="bg-white text-blue-700 hover:bg-blue-50 font-bold px-6 py-3 rounded-lg transition-colors">📞 Chiama Ora</a>
            <a href="https://wa.me/393515022219" target="_blank" class="bg-green-500 hover:bg-green-400 text-white font-bold px-6 py-3 rounded-lg transition-colors">💬 WhatsApp</a>
        </div>
    </div>
</section>
@endsection
