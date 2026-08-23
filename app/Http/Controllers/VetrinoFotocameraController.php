<?php

namespace App\Http\Controllers;

use App\Models\CameraLensModel;

class VetrinoFotocameraController extends Controller
{
    /**
     * Hub /vetrino-fotocamera-iphone — tabella prezzi di tutti i modelli, FAQ, prenotazione.
     */
    public function hub()
    {
        $models = CameraLensModel::orderBy('id')->get();

        $faqs = $this->hubFaqs();

        $seo = [
            'title' => 'Vetrino Fotocamera iPhone Rotto? Sostituzione a Torino in 30 Min | 60€ Tutti i Modelli',
            'description' => 'Sostituzione vetrino fotocamera iPhone a Torino: prezzo unico 60€ tutto incluso, per tutti i modelli. 30 minuti, garanzia 12 mesi, diagnosi gratuita. Corso Allamano 17.',
            'canonical' => url('/vetrino-fotocamera-iphone'),
            'schema' => [
                '@context' => 'https://schema.org',
                '@graph' => [
                    $this->faqPageSchema($faqs),
                ],
            ],
        ];

        return view('vetrino-fotocamera.index', compact('models', 'faqs', 'seo'));
    }

    /**
     * Pagina modello /vetrino-fotocamera-iphone/{slug} — 404 se lo slug non esiste.
     */
    public function show(string $slug)
    {
        $model = CameraLensModel::where('slug', $slug)->first();

        if (!$model) {
            abort(404);
        }

        $prev = CameraLensModel::where('id', '<', $model->id)->orderByDesc('id')->first();
        $next = CameraLensModel::where('id', '>', $model->id)->orderBy('id')->first();

        $faqs = $this->modelFaqs($model);

        $seo = [
            'title' => $model->meta_title,
            'description' => $model->meta_description,
            'canonical' => url('/vetrino-fotocamera-iphone/' . $model->slug),
            'schema' => [
                '@context' => 'https://schema.org',
                '@graph' => [
                    $this->breadcrumbSchema($model),
                    $this->serviceSchema($model),
                    $this->faqPageSchema($faqs),
                ],
            ],
        ];

        return view('vetrino-fotocamera.show', compact('model', 'prev', 'next', 'faqs', 'seo'));
    }

    /**
     * FAQ dell'hub (strategia sezione 9.1).
     */
    private function hubFaqs(): array
    {
        return [
            ['Quanto costa cambiare il vetrino della fotocamera di un iPhone?', '60€ per tutti i modelli, tutto incluso: ricambio, manodopera e garanzia 12 mesi. Il prezzo è unico e non cambia in base al modello.'],
            ['Si può sostituire solo il vetrino senza cambiare la fotocamera?', 'Sì, nella maggior parte dei casi. Se la caduta non ha danneggiato l\'obiettivo interno si sostituisce solo il vetro protettivo esterno.'],
            ['Quanto dura la riparazione?', '30-60 minuti in negozio, senza appuntamento.'],
            ['Perdo i dati o le foto?', 'No, l\'intervento non tocca la memoria del telefono.'],
            ['Il Face ID e le altre funzioni restano intatti?', 'Sì, il vetrino della fotocamera posteriore non è collegato al Face ID né ad altre funzioni del telefono.'],
            ['La riparazione è coperta da garanzia?', 'Sì, 12 mesi su ricambio e manodopera.'],
        ];
    }

    /**
     * FAQ specifiche del modello (nome del modello dentro domanda e risposta,
     * anti-duplicazione — strategia sezione 6.3).
     */
    private function modelFaqs(CameraLensModel $model): array
    {
        return [
            ["Quanto costa cambiare il vetrino della fotocamera di {$model->name}?", "Il prezzo è unico: 60€ per {$model->name} come per tutti i modelli iPhone, tutto incluso (ricambio, manodopera, garanzia 12 mesi)."],
            ["Su {$model->name} si può cambiare solo il vetrino senza sostituire la fotocamera?", "Sì, nella maggior parte dei casi. Se la caduta non ha danneggiato l'obiettivo interno di {$model->name}, sostituiamo solo il vetro protettivo esterno. Se anche la fotocamera è danneggiata, te lo diciamo prima con una diagnosi gratuita."],
            ["Quanto dura la sostituzione del vetrino fotocamera di {$model->name}?", "30 minuti nel nostro laboratorio in Corso Allamano 17 a Torino, anche senza appuntamento."],
            ["Perdo dati o foto durante la riparazione di {$model->name}?", "No, l'intervento sul vetrino fotocamera non tocca la memoria del telefono: dati, foto e app restano al loro posto."],
            ["La riparazione del vetrino di {$model->name} è garantita?", "Sì, 12 mesi di garanzia su ricambio e manodopera."],
        ];
    }

    private function breadcrumbSchema(CameraLensModel $model): array
    {
        return [
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => url('/')],
                ['@type' => 'ListItem', 'position' => 2, 'name' => 'Vetrino Fotocamera iPhone', 'item' => url('/vetrino-fotocamera-iphone')],
                ['@type' => 'ListItem', 'position' => 3, 'name' => $model->name, 'item' => url('/vetrino-fotocamera-iphone/' . $model->slug)],
            ],
        ];
    }

    private function serviceSchema(CameraLensModel $model): array
    {
        return [
            '@type' => 'Service',
            'name' => 'Sostituzione vetrino fotocamera ' . $model->name,
            'description' => $model->meta_description,
            'provider' => [
                '@type' => 'LocalBusiness',
                'name' => 'iPhone Torino',
                'address' => [
                    '@type' => 'PostalAddress',
                    'streetAddress' => 'Corso Allamano 17',
                    'addressLocality' => 'Torino',
                    'addressCountry' => 'IT',
                ],
            ],
            'areaServed' => [
                '@type' => 'City',
                'name' => 'Torino',
            ],
            'offers' => [
                '@type' => 'Offer',
                'name' => 'Sostituzione vetrino fotocamera ' . $model->name,
                'price' => number_format((float) $model->price, 2, '.', ''),
                'priceCurrency' => 'EUR',
            ],
        ];
    }

    private function faqPageSchema(array $faqs): array
    {
        return [
            '@type' => 'FAQPage',
            'mainEntity' => array_map(fn ($faq) => [
                '@type' => 'Question',
                'name' => $faq[0],
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => $faq[1],
                ],
            ], $faqs),
        ];
    }
}
