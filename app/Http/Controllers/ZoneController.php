<?php

namespace App\Http\Controllers;

use App\Data\ZonesData;
use App\Data\ServicesData;

class ZoneController extends Controller
{
    public function index()
    {
        $zones = ZonesData::all();

        $seo = [
            'title' => 'Riparazione iPhone a Torino - Tutte le Zone | iPhone Torino',
            'description' => 'Servizio di riparazione iPhone in tutta Torino: Centro, Mirafiori, Santa Rita, San Salvario, Aurora. Intervento rapido in tutta la città.',
            'canonical' => url('/zone'),
        ];

        return view('zones.index', compact('zones', 'seo'));
    }

    public function show(string $slug)
    {
        $zone = ZonesData::findBySlug($slug);

        if (!$zone) {
            abort(404);
        }

        $services = ServicesData::all();
        $allZones = ZonesData::all();

        $seo = [
            'title' => $zone['meta_title'],
            'description' => $zone['meta_description'],
            'canonical' => url('/zone/' . $slug),
            'schema' => $this->getZoneSchema($zone),
        ];

        return view('zones.show', compact('zone', 'services', 'allZones', 'seo'));
    }

    private function getZoneSchema(array $zone): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'LocalBusiness',
            'name' => 'iPhone Torino - ' . $zone['title'],
            'description' => $zone['meta_description'],
            'areaServed' => [
                '@type' => 'Place',
                'name' => implode(', ', $zone['areas']),
            ],
            'url' => url('/zone/' . $zone['slug']),
        ];
    }
}
