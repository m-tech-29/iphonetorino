@extends('layouts.app')

@php
$breadcrumbs = [
    ['name' => 'Home', 'url' => route('home')],
    ['name' => 'Zone di Torino', 'url' => route('zones.index')],
];
@endphp

@section('content')
<section class="py-12 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h1 class="section-title">Riparazione iPhone in Tutta Torino</h1>
            <p class="section-subtitle">Serviamo tutti i quartieri di Torino. Vieni da noi o chiamaci da qualsiasi zona della città.</p>
        </div>
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($zones as $zone)
            <a href="{{ route('zones.show', $zone['slug']) }}"
               class="bg-white rounded-xl shadow-md p-6 border border-gray-100 hover:shadow-xl hover:border-blue-200 transition-all group">
                <div class="text-3xl mb-3">📍</div>
                <h2 class="text-lg font-bold text-gray-900 group-hover:text-blue-700 mb-2 transition-colors">{{ $zone['title'] }}</h2>
                <p class="text-sm text-gray-600 mb-4">{{ Str::limit($zone['content'], 120) }}</p>
                <div class="flex flex-wrap gap-1 mb-3">
                    @foreach($zone['areas'] as $area)
                    <span class="bg-blue-50 text-blue-700 text-xs px-2 py-1 rounded-full">{{ $area }}</span>
                    @endforeach
                </div>
                <div class="text-blue-600 font-medium text-sm">Scopri →</div>
            </a>
            @endforeach
        </div>
    </div>
</section>

<section class="py-12 bg-white">
    <div class="container mx-auto px-4 text-center">
        <h2 class="text-2xl font-bold text-gray-900 mb-4">Raggiungerci è Facile</h2>
        <p class="text-gray-600 mb-8 max-w-2xl mx-auto">Il nostro centro di riparazione iPhone è nel cuore di Torino, facilmente raggiungibile con i mezzi pubblici (metro, bus, tram) e con l'auto. Parcheggio disponibile nelle vicinanze.</p>
        <div class="flex gap-4 justify-center flex-wrap">
            <a href="tel:+390110000000" class="btn-primary">📞 011 000 0000</a>
            <a href="{{ route('contact') }}" class="btn-outline">📍 Come Arrivare</a>
        </div>
    </div>
</section>
@endsection
