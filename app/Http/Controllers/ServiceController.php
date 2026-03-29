<?php

namespace App\Http\Controllers;

use App\Data\ServicesData;
use Illuminate\Http\Response;

class ServiceController extends Controller
{
    public function index()
    {
        $services = ServicesData::all();

        $seo = [
            'title' => 'Servizi di Riparazione iPhone Torino | iPhone Torino',
            'description' => 'Tutti i servizi di riparazione iPhone a Torino: schermo, batteria, fotocamera, connettore, danni acqua, software. Garanzia 12 mesi.',
            'canonical' => url('/servizi'),
        ];

        return view('services.index', compact('services', 'seo'));
    }

    public function show(string $slug)
    {
        $service = ServicesData::findBySlug($slug);

        if (!$service) {
            abort(404);
        }

        $allServices = ServicesData::all();
        $relatedServices = array_filter($allServices, fn($s) => $s['slug'] !== $slug);
        $relatedServices = array_slice($relatedServices, 0, 4);

        $seo = [
            'title' => $service['meta_title'],
            'description' => $service['meta_description'],
            'canonical' => url('/servizi/' . $slug),
            'schema' => $this->getServiceSchema($service),
        ];

        return view('services.show', compact('service', 'relatedServices', 'seo'));
    }

    private function getServiceSchema(array $service): array
    {
        $faqSchema = [];
        foreach ($service['faq'] as $faq) {
            $faqSchema[] = [
                '@type' => 'Question',
                'name' => $faq['q'],
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => $faq['a'],
                ],
            ];
        }

        return [
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => 'Service',
                    'name' => $service['title'],
                    'description' => $service['meta_description'],
                    'provider' => [
                        '@type' => 'LocalBusiness',
                        'name' => 'iPhone Torino',
                        'url' => url('/'),
                    ],
                    'areaServed' => 'Torino',
                    'offers' => [
                        '@type' => 'Offer',
                        'price' => $service['price_from'],
                        'priceCurrency' => 'EUR',
                    ],
                ],
                [
                    '@type' => 'FAQPage',
                    'mainEntity' => $faqSchema,
                ],
            ],
        ];
    }
}
