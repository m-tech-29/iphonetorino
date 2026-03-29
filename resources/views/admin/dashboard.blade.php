@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-2xl font-bold text-gray-900 mb-6">Dashboard Admin - iPhone Torino</h1>
    <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <div class="text-3xl mb-2">🔧</div>
            <div class="text-2xl font-bold text-blue-700">Servizi</div>
            <a href="{{ route('admin.services.index') }}" class="text-blue-600 text-sm hover:underline mt-2 block">Gestisci →</a>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <div class="text-3xl mb-2">📝</div>
            <div class="text-2xl font-bold text-blue-700">Blog</div>
            <a href="{{ route('admin.blog.index') }}" class="text-blue-600 text-sm hover:underline mt-2 block">Gestisci →</a>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <div class="text-3xl mb-2">⭐</div>
            <div class="text-2xl font-bold text-blue-700">Recensioni</div>
            <a href="{{ route('admin.reviews.index') }}" class="text-blue-600 text-sm hover:underline mt-2 block">Gestisci →</a>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <div class="text-3xl mb-2">📬</div>
            <div class="text-2xl font-bold text-blue-700">Contatti</div>
            <a href="{{ route('admin.contacts.index') }}" class="text-blue-600 text-sm hover:underline mt-2 block">Visualizza →</a>
        </div>
    </div>
    <div class="grid sm:grid-cols-2 gap-4">
        <a href="{{ route('home') }}" target="_blank" class="btn-outline">Visualizza Sito →</a>
        <form method="POST" action="{{ route('logout') }}">@csrf
            <button type="submit" class="btn-primary w-full justify-center">Logout</button>
        </form>
    </div>
</div>
@endsection
