@extends('layouts.app')

@php
$breadcrumbs = [
    ['name' => 'Home', 'url' => route('home')],
    ['name' => 'Preventivo Gratuito', 'url' => route('quote')],
];
@endphp

@section('content')
<section class="py-16 bg-gray-50">
    <div class="container mx-auto px-4 max-w-2xl">
        <div class="text-center mb-10">
            <h1 class="section-title">Richiedi un Preventivo Gratuito</h1>
            <p class="section-subtitle">Compila il modulo e ti risponderemo entro 30 minuti durante l'orario di lavoro.</p>
        </div>

        @if(session('success'))
            <div class="bg-green-50 border border-green-200 text-green-800 rounded-xl p-6 mb-6 flex items-center gap-3">
                <svg class="w-6 h-6 text-green-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <div>
                    <div class="font-semibold">{{ session('success') }}</div>
                    <div class="text-sm text-green-700 mt-1">Puoi anche chiamarci direttamente al <a href="tel:+393515022219" class="font-bold underline">351 502 2219</a></div>
                </div>
            </div>
        @endif

        <div class="bg-white rounded-xl shadow-md border border-gray-100 p-8">
            <form action="{{ route('quote.store') }}" method="POST" class="space-y-5">
                @csrf
                <div class="grid sm:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nome e Cognome *</label>
                        <input type="text" name="name" required value="{{ old('name') }}"
                               placeholder="Mario Rossi"
                               class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('name') border-red-400 @enderror">
                        @error('name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Telefono *</label>
                        <input type="tel" name="phone" required value="{{ old('phone') }}"
                               placeholder="+39 333 123 4567"
                               class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('phone') border-red-400 @enderror">
                        @error('phone')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}"
                           placeholder="tua@email.com"
                           class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Modello iPhone *</label>
                    <select name="model" required class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('model') border-red-400 @enderror">
                        <option value="">Seleziona il modello...</option>
                        @foreach(['iPhone 16 Pro Max','iPhone 16 Pro','iPhone 16','iPhone 15 Pro Max','iPhone 15 Pro','iPhone 15','iPhone 14 Pro Max','iPhone 14 Pro','iPhone 14','iPhone 13 Pro Max','iPhone 13 Pro','iPhone 13','iPhone 12 Pro Max','iPhone 12 Pro','iPhone 12','iPhone 11 Pro Max','iPhone 11 Pro','iPhone 11','iPhone XS Max','iPhone XS','iPhone XR','iPhone X','iPhone 8 Plus','iPhone 8','Altro'] as $m)
                        <option value="{{ $m }}" {{ old('model') === $m ? 'selected' : '' }}>{{ $m }}</option>
                        @endforeach
                    </select>
                    @error('model')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tipo di Riparazione *</label>
                    <select name="service" required class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('service') border-red-400 @enderror">
                        <option value="">Seleziona il servizio...</option>
                        @foreach($services as $service)
                        <option value="{{ $service['slug'] }}" {{ old('service') === $service['slug'] ? 'selected' : '' }}>{{ $service['title'] }}</option>
                        @endforeach
                        <option value="altro">Altro problema</option>
                    </select>
                    @error('service')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Descrizione del problema</label>
                    <textarea name="description" rows="3"
                              placeholder="Descrivi brevemente il problema (opzionale)"
                              class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-transparent resize-none">{{ old('description') }}</textarea>
                </div>
                <div class="flex items-start gap-2">
                    <input type="checkbox" name="privacy" id="privacy" required class="mt-1 rounded border-gray-300">
                    <label for="privacy" class="text-sm text-gray-600">
                        Accetto la <a href="#" class="text-blue-700 hover:underline">Privacy Policy</a> e autorizzo il trattamento dei dati personali. *
                    </label>
                </div>
                <button type="submit" class="btn-primary w-full justify-center text-lg py-4">
                    Invia Richiesta di Preventivo →
                </button>
            </form>
        </div>

        <div class="mt-8 grid sm:grid-cols-2 gap-4 text-center">
            <a href="tel:+393515022219" class="bg-blue-700 text-white rounded-xl p-5 hover:bg-blue-800 transition-colors">
                <div class="text-2xl mb-2">📞</div>
                <div class="font-bold">Chiama Subito</div>
                <div class="text-blue-200 text-sm">351 502 2219</div>
            </a>
            <a href="https://wa.me/393515022219?text=Ciao,%20vorrei%20un%20preventivo%20gratuito" target="_blank"
               class="bg-green-500 text-white rounded-xl p-5 hover:bg-green-600 transition-colors">
                <div class="text-2xl mb-2">💬</div>
                <div class="font-bold">WhatsApp</div>
                <div class="text-green-100 text-sm">Risposta in minuti</div>
            </a>
        </div>
    </div>
</section>
@endsection
