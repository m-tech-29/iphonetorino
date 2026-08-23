@extends('layouts.app')

@php
$breadcrumbs = [
    ['name' => 'Home', 'url' => route('home')],
    ['name' => 'Modelli iPhone', 'url' => route('models.index')],
];
@endphp

@section('content')
<section class="py-12 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h1 class="section-title">Riparazione iPhone per Modello a Torino</h1>
            <p class="section-subtitle">Prezzi specifici e ricambi compatibili per ogni modello iPhone. Garanzia 12 mesi.</p>
        </div>
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @foreach($models as $model)
            <a href="{{ route('models.show', $model['slug']) }}"
               class="bg-white rounded-xl shadow-md p-6 border border-gray-100 hover:shadow-xl hover:border-blue-200 transition-all group">
                <div class="text-4xl mb-3">📱</div>
                <h2 class="text-lg font-bold text-gray-900 group-hover:text-blue-700 transition-colors">{{ $model['title'] }}</h2>
                <p class="text-sm text-gray-500 mb-4">{{ $model['year'] }}</p>
                <div class="text-sm text-gray-600 mb-4">{{ $model['intro'] }}</div>
                <div class="text-blue-600 font-medium text-sm">Vedi prezzi →</div>
            </a>
            @endforeach
        </div>
    </div>
</section>

<section class="py-12 bg-blue-700 text-white">
    <div class="container mx-auto px-4 text-center">
        <h2 class="text-2xl font-bold mb-4">Non vedi il tuo modello?</h2>
        <p class="text-blue-100 mb-6">Contattaci: ripariamo anche modelli più vecchi. Diagnosi sempre gratuita.</p>
        <div class="flex gap-4 justify-center flex-wrap">
            <a href="tel:+393515022219" class="bg-white text-blue-700 hover:bg-blue-50 font-bold px-6 py-3 rounded-lg transition-colors">📞 Chiama Ora</a>
            <a href="https://wa.me/393515022219" target="_blank" class="bg-green-500 hover:bg-green-400 text-white font-bold px-6 py-3 rounded-lg transition-colors">💬 WhatsApp</a>
        </div>
    </div>
</section>
@endsection
