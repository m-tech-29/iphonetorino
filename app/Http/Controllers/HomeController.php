<?php

namespace App\Http\Controllers;

use App\Data\ServicesData;
use App\Data\ModelsData;

class HomeController extends Controller
{
    public function index()
    {
        $services = ServicesData::all();
        $models = ModelsData::all();

        $reviews = [
            ['name' => 'Marco B.', 'rating' => 5, 'text' => 'Schermo rotto riparato in meno di un\'ora. Qualità eccellente e prezzo onesto. Consiglio vivamente!', 'date' => '2 settimane fa'],
            ['name' => 'Giulia M.', 'rating' => 5, 'text' => 'Batteria sostituita in 20 minuti. L\'iPhone è come nuovo! Tecnici professionali e cortesi.', 'date' => '1 mese fa'],
            ['name' => 'Alessandro T.', 'rating' => 5, 'text' => 'iPhone caduto nell\'acqua, pensavo fosse perso. L\'hanno salvato in giornata. Miracolosi!', 'date' => '3 settimane fa'],
            ['name' => 'Sara P.', 'rating' => 5, 'text' => 'Fotocamera riparata perfettamente. Ora scatta meglio di prima. Ottimo servizio!', 'date' => '1 mese fa'],
            ['name' => 'Luca R.', 'rating' => 5, 'text' => 'Prezzo trasparente, nessuna sorpresa. Garanzia rispettata quando ho avuto un piccolo problema dopo.', 'date' => '2 mesi fa'],
            ['name' => 'Francesca N.', 'rating' => 5, 'text' => 'Velocissimi! Connettore Lightning sostituito mentre aspettavo. Tornerò sicuramente.', 'date' => '3 settimane fa'],
        ];

        $seo = [
            'title' => 'Riparazione iPhone Torino - Assistenza Rapida e Professionale | iPhone Torino',
            'description' => 'Centro riparazione iPhone a Torino. Schermo, batteria, fotocamera, danni acqua. Garanzia 12 mesi, intervento in 30 minuti. Prenota subito o chiamaci.',
            'canonical' => url('/'),
            'schema' => $this->getHomeSchema(),
        ];

        return view('home.index', compact('services', 'models', 'reviews', 'seo'));
    }

    private function getHomeSchema(): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'LocalBusiness',
            'name' => 'iPhone Torino - Centro Riparazione',
            'image' => url('/images/logo.png'),
            'description' => 'Centro specializzato nella riparazione iPhone a Torino. Schermo, batteria, fotocamera e molto altro.',
            'url' => url('/'),
            'telephone' => '+393XXX000000',
            'priceRange' => '€€',
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => 'Via Esempio 1',
                'addressLocality' => 'Torino',
                'addressRegion' => 'TO',
                'postalCode' => '10100',
                'addressCountry' => 'IT',
            ],
            'geo' => [
                '@type' => 'GeoCoordinates',
                'latitude' => 45.0703,
                'longitude' => 7.6869,
            ],
            'openingHoursSpecification' => [
                [
                    '@type' => 'OpeningHoursSpecification',
                    'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'],
                    'opens' => '09:00',
                    'closes' => '19:00',
                ],
                [
                    '@type' => 'OpeningHoursSpecification',
                    'dayOfWeek' => 'Saturday',
                    'opens' => '09:00',
                    'closes' => '17:00',
                ],
            ],
            'aggregateRating' => [
                '@type' => 'AggregateRating',
                'ratingValue' => '4.9',
                'reviewCount' => '247',
            ],
            'sameAs' => [
                'https://www.facebook.com/iphonetorino',
                'https://www.instagram.com/iphonetorino',
            ],
        ];
    }
}
