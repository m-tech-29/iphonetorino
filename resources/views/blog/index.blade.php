@extends('layouts.app')

@php
$breadcrumbs = [
    ['name' => 'Home', 'url' => route('home')],
    ['name' => 'Blog', 'url' => route('blog.index')],
];
@endphp

@section('content')
<section class="py-12 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h1 class="section-title">Blog iPhone Torino</h1>
            <p class="section-subtitle">Consigli, guide e notizie sulla riparazione e manutenzione iPhone.</p>
        </div>
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($posts as $post)
            <a href="{{ route('blog.show', $post['slug']) }}"
               class="bg-white rounded-xl shadow-md border border-gray-100 overflow-hidden hover:shadow-xl transition-all group">
                <div class="h-40 bg-gradient-to-br from-blue-100 to-blue-200 flex items-center justify-center">
                    <span class="text-5xl">📱</span>
                </div>
                <div class="p-6">
                    <div class="flex items-center gap-2 text-xs text-gray-400 mb-3">
                        <span class="bg-blue-50 text-blue-700 px-2 py-0.5 rounded-full font-medium">{{ $post['category'] }}</span>
                        <span>{{ \Carbon\Carbon::parse($post['date'])->format('d/m/Y') }}</span>
                    </div>
                    <h2 class="font-bold text-gray-900 group-hover:text-blue-700 mb-2 transition-colors">{{ $post['title'] }}</h2>
                    <p class="text-gray-600 text-sm">{{ $post['excerpt'] }}</p>
                    <div class="text-blue-600 text-sm font-medium mt-4">Leggi →</div>
                </div>
            </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
