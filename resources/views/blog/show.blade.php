@extends('layouts.app')

@php
$breadcrumbs = [
    ['name' => 'Home', 'url' => route('home')],
    ['name' => 'Blog', 'url' => route('blog.index')],
    ['name' => $post['title'], 'url' => route('blog.show', $post['slug'])],
];
@endphp

@section('content')
<article class="py-12 bg-white">
    <div class="container mx-auto px-4 max-w-3xl">
        <div class="mb-6">
            <div class="flex items-center gap-2 text-sm text-gray-400 mb-4">
                <span class="bg-blue-50 text-blue-700 px-2 py-0.5 rounded-full font-medium">{{ $post['category'] }}</span>
                <span>{{ \Carbon\Carbon::parse($post['date'])->format('d/m/Y') }}</span>
            </div>
            <h1 class="text-3xl md:text-4xl font-extrabold text-gray-900 mb-6">{{ $post['title'] }}</h1>
        </div>
        <div class="prose max-w-none text-gray-700 leading-relaxed mb-12">
            {!! $post['content'] !!}
        </div>
        <div class="bg-blue-50 border border-blue-200 rounded-xl p-6 text-center">
            <h3 class="font-bold text-gray-900 mb-2">Hai bisogno di aiuto con il tuo iPhone?</h3>
            <p class="text-gray-600 mb-4">Il nostro centro a Torino è pronto ad aiutarti. Diagnosi gratuita.</p>
            <div class="flex gap-3 justify-center flex-wrap">
                <a href="tel:+393515022219" class="btn-primary"><span aria-hidden="true">📞</span> Chiama Ora</a>
                <a href="https://wa.me/393515022219?text=Ciao,%20ho%20letto%20l'articolo%20{{ urlencode($post['title']) }}%20e%20avrei%20bisogno%20di%20assistenza%20per%20il%20mio%20iPhone" target="_blank" rel="noopener" class="btn-whatsapp"><span aria-hidden="true">💬</span> WhatsApp</a>
                <a href="{{ route('quote') }}" class="btn-outline">Preventivo Gratuito</a>
            </div>
        </div>
    </div>
</article>
@endsection
