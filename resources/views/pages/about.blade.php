@extends('layouts.app')

@php
$breadcrumbs = [
    ['name' => 'Home', 'url' => route('home')],
    ['name' => 'Chi Siamo', 'url' => route('about')],
];
@endphp

@section('content')
<section class="py-16 bg-white">
    <div class="container mx-auto px-4">
        <div class="max-w-3xl mx-auto text-center mb-16">
            <h1 class="section-title">Chi Siamo</h1>
            <p class="text-xl text-gray-600 leading-relaxed">Il centro di riparazione iPhone di fiducia a Torino dal 2014. Tecnici certificati, ricambi di qualità, garanzia reale.</p>
        </div>

        <div class="grid lg:grid-cols-2 gap-12 items-center mb-16">
            <div>
                <h2 class="text-2xl font-bold text-gray-900 mb-4">La nostra storia</h2>
                <div class="space-y-4 text-gray-600 leading-relaxed">
                    <p>iPhone Torino nasce nel 2014 dalla passione di un gruppo di tecnici torinesi per la tecnologia Apple. In un periodo in cui i centri di riparazione erano pochi e i prezzi altissimi, abbiamo deciso di creare un'alternativa seria, professionale e accessibile per i possessori di iPhone a Torino.</p>
                    <p>In dieci anni di attività abbiamo riparato oltre 5.000 iPhone, guadagnandoci la fiducia di migliaia di clienti in tutta la città. Dalla Crocetta a Mirafiori, da San Salvario al Quadrilatero Romano, siamo diventati il punto di riferimento per la riparazione iPhone a Torino.</p>
                    <p>La nostra filosofia è semplice: qualità senza compromessi, prezzi trasparenti, servizio veloce. Ogni riparazione viene eseguita con cura e attenzione, come se fosse il nostro iPhone personale.</p>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div class="bg-blue-50 rounded-xl p-6 text-center">
                    <div class="text-4xl font-extrabold text-blue-700">10+</div>
                    <div class="text-gray-600 mt-1">Anni di Esperienza</div>
                </div>
                <div class="bg-blue-50 rounded-xl p-6 text-center">
                    <div class="text-4xl font-extrabold text-blue-700">5.000+</div>
                    <div class="text-gray-600 mt-1">iPhone Riparati</div>
                </div>
                <div class="bg-blue-50 rounded-xl p-6 text-center">
                    <div class="text-4xl font-extrabold text-blue-700">4.9★</div>
                    <div class="text-gray-600 mt-1">Media Recensioni</div>
                </div>
                <div class="bg-blue-50 rounded-xl p-6 text-center">
                    <div class="text-4xl font-extrabold text-blue-700">12 mesi</div>
                    <div class="text-gray-600 mt-1">Garanzia Inclusa</div>
                </div>
            </div>
        </div>

        <div class="bg-gray-50 rounded-2xl p-8 md:p-12 mb-16">
            <h2 class="text-2xl font-bold text-gray-900 mb-8 text-center">I Nostri Valori</h2>
            <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach([
                    ['icon' => '🎯', 'title' => 'Professionalità', 'desc' => 'Tecnici formati e aggiornati sulle ultime tecnologie Apple. Ogni riparazione è eseguita con strumenti professionali.'],
                    ['icon' => '💰', 'title' => 'Trasparenza', 'desc' => 'Prezzi chiari e preventivo gratuito prima di ogni intervento. Nessuna sorpresa al momento del pagamento.'],
                    ['icon' => '⚡', 'title' => 'Velocità', 'desc' => 'La maggior parte delle riparazioni viene completata in 30-60 minuti. Il tuo tempo è prezioso.'],
                    ['icon' => '🛡️', 'title' => 'Garanzia', 'desc' => '12 mesi di garanzia su ogni ricambio installato. Se c\'è un problema legato alla nostra riparazione, lo risolviamo gratis.'],
                ] as $value)
                <div class="text-center">
                    <div class="text-4xl mb-3">{{ $value['icon'] }}</div>
                    <h3 class="font-bold text-gray-900 mb-2">{{ $value['title'] }}</h3>
                    <p class="text-gray-600 text-sm">{{ $value['desc'] }}</p>
                </div>
                @endforeach
            </div>
        </div>

        <div class="text-center">
            <h2 class="text-2xl font-bold text-gray-900 mb-4">Vieni a trovarci</h2>
            <p class="text-gray-600 mb-6">Siamo in Via Roma 1, nel cuore di Torino. Nessun appuntamento necessario.</p>
            <div class="flex gap-4 justify-center flex-wrap">
                <a href="tel:+390110000000" class="btn-primary">📞 011 000 0000</a>
                <a href="{{ route('contact') }}" class="btn-outline">📍 Come Arrivare</a>
            </div>
        </div>
    </div>
</section>
@endsection
