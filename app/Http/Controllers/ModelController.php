<?php

namespace App\Http\Controllers;

use App\Data\ModelsData;
use App\Data\ServicesData;

class ModelController extends Controller
{
    public function index()
    {
        $models = ModelsData::all();

        $seo = [
            'title' => 'Riparazione iPhone per Modello - Tutti i Modelli | iPhone Torino',
            'description' => 'Riparazione iPhone a Torino per tutti i modelli: iPhone 16, 15, 14, 13, 12, 11, X. Prezzi specifici per ogni modello, garanzia 12 mesi.',
            'canonical' => url('/modelli'),
        ];

        return view('models.index', compact('models', 'seo'));
    }

    public function show(string $slug)
    {
        $model = ModelsData::findBySlug($slug);

        if (!$model) {
            abort(404);
        }

        $allModels = ModelsData::all();
        $services = ServicesData::all();

        $seo = [
            'title' => $model['meta_title'],
            'description' => $model['meta_description'],
            'canonical' => url('/modelli/' . $slug),
            'schema' => $this->getModelSchema($model),
        ];

        return view('models.show', compact('model', 'allModels', 'services', 'seo'));
    }

    private function getModelSchema(array $model): array
    {
        $offers = [];
        foreach ($model['repairs'] as $repair) {
            $offers[] = [
                '@type' => 'Offer',
                'name' => $repair['name'],
                'price' => $repair['price'],
                'priceCurrency' => 'EUR',
            ];
        }

        return [
            '@context' => 'https://schema.org',
            '@type' => 'Service',
            'name' => $model['title'] . ' - Centro Riparazione Torino',
            'description' => $model['meta_description'],
            'provider' => [
                '@type' => 'LocalBusiness',
                'name' => 'iPhone Torino',
            ],
            'offers' => $offers,
        ];
    }
}
