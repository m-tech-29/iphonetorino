<?php

namespace App\Http\Controllers;

use App\Data\ServicesData;
use App\Data\ModelsData;
use App\Data\ZonesData;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function index(): Response
    {
        $services = ServicesData::all();
        $models = ModelsData::all();
        $zones = ZonesData::all();

        $urls = [];

        // Static pages
        $staticPages = [
            ['url' => url('/'), 'priority' => '1.0', 'changefreq' => 'weekly'],
            ['url' => url('/servizi'), 'priority' => '0.9', 'changefreq' => 'weekly'],
            ['url' => url('/modelli'), 'priority' => '0.9', 'changefreq' => 'weekly'],
            ['url' => url('/zone'), 'priority' => '0.8', 'changefreq' => 'monthly'],
            ['url' => url('/prezzi'), 'priority' => '0.8', 'changefreq' => 'weekly'],
            ['url' => url('/contatti'), 'priority' => '0.7', 'changefreq' => 'monthly'],
            ['url' => url('/chi-siamo'), 'priority' => '0.6', 'changefreq' => 'monthly'],
            ['url' => url('/preventivo'), 'priority' => '0.8', 'changefreq' => 'monthly'],
            ['url' => url('/blog'), 'priority' => '0.7', 'changefreq' => 'weekly'],
        ];

        foreach ($staticPages as $page) {
            $urls[] = $page;
        }

        // Service pages
        foreach ($services as $service) {
            $urls[] = [
                'url' => url('/servizi/' . $service['slug']),
                'priority' => '0.9',
                'changefreq' => 'monthly',
            ];
        }

        // Model pages
        foreach ($models as $model) {
            $urls[] = [
                'url' => url('/modelli/' . $model['slug']),
                'priority' => '0.8',
                'changefreq' => 'monthly',
            ];
        }

        // Zone pages
        foreach ($zones as $zone) {
            $urls[] = [
                'url' => url('/zone/' . $zone['slug']),
                'priority' => '0.7',
                'changefreq' => 'monthly',
            ];
        }

        // Blog posts
        // TODO: sincronizzare con BlogController::getSamplePosts quando il blog passa a DB
        $blogPosts = [
            ['slug' => 'come-capire-se-batteria-iphone-va-sostituita', 'lastmod' => '2024-01-15'],
            ['slug' => 'cosa-fare-iphone-caduto-acqua', 'lastmod' => '2024-01-08'],
            ['slug' => 'differenza-display-originale-compatibile-iphone', 'lastmod' => '2023-12-20'],
            ['slug' => 'batteria-gonfia-iphone-13-schermo-sollevato', 'lastmod' => '2026-07-30'],
        ];

        foreach ($blogPosts as $post) {
            $urls[] = [
                'url' => url('/blog/' . $post['slug']),
                'lastmod' => $post['lastmod'],
                'priority' => '0.6',
                'changefreq' => 'monthly',
            ];
        }

        // Vetrino fotocamera: hub + pagine modello (da DB)
        $urls[] = ['url' => url('/vetrino-fotocamera-iphone'), 'priority' => '0.9', 'changefreq' => 'weekly'];

        if (\Illuminate\Support\Facades\Schema::hasTable('camera_lens_models')) {
            foreach (\App\Models\CameraLensModel::all() as $lensModel) {
                $urls[] = [
                    'url' => url('/vetrino-fotocamera-iphone/' . $lensModel->slug),
                    'priority' => '0.8',
                    'changefreq' => 'monthly',
                ];
            }
        }

        $content = view('sitemap', compact('urls'))->render();

        return response($content, 200, ['Content-Type' => 'application/xml']);
    }

    public function robots(): Response
    {
        $content = "User-agent: *\nAllow: /\nDisallow: /admin/\nDisallow: /login\nSitemap: " . url('/sitemap.xml');

        return response($content, 200, ['Content-Type' => 'text/plain']);
    }
}
