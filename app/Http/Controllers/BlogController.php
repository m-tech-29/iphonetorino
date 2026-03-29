<?php

namespace App\Http\Controllers;

class BlogController extends Controller
{
    public function index()
    {
        $posts = $this->getSamplePosts();

        $seo = [
            'title' => 'Blog Riparazione iPhone Torino - Consigli e Guide | iPhone Torino',
            'description' => 'Blog con consigli, guide e notizie sulla riparazione iPhone. Come prendersi cura del tuo iPhone a Torino.',
            'canonical' => url('/blog'),
        ];

        return view('blog.index', compact('posts', 'seo'));
    }

    public function show(string $slug)
    {
        $post = collect($this->getSamplePosts())->firstWhere('slug', $slug);

        if (!$post) {
            abort(404);
        }

        $seo = [
            'title' => $post['meta_title'],
            'description' => $post['meta_description'],
            'canonical' => url('/blog/' . $slug),
        ];

        return view('blog.show', compact('post', 'seo'));
    }

    private function getSamplePosts(): array
    {
        return [
            [
                'slug' => 'come-capire-se-batteria-iphone-va-sostituita',
                'title' => 'Come capire se la batteria del tuo iPhone va sostituita',
                'excerpt' => 'Scopri i segnali che indicano che è ora di sostituire la batteria del tuo iPhone e come verificarne lo stato.',
                'meta_title' => 'Come capire se la batteria iPhone va sostituita | iPhone Torino',
                'meta_description' => 'Guida completa per capire quando sostituire la batteria iPhone. Sintomi, verifica stato batteria, consigli pratici.',
                'date' => '2024-01-15',
                'category' => 'Guide',
                'image' => null,
                'content' => '<p>La batteria è uno dei componenti più soggetti a usura dell\'iPhone. Con l\'uso quotidiano, la capacità si riduce progressivamente...</p>',
            ],
            [
                'slug' => 'cosa-fare-iphone-caduto-acqua',
                'title' => 'Cosa fare se il tuo iPhone è caduto nell\'acqua',
                'excerpt' => 'Guida di emergenza: i passi da seguire immediatamente dopo che il tuo iPhone è entrato in contatto con l\'acqua.',
                'meta_title' => 'iPhone caduto in acqua: cosa fare subito | iPhone Torino',
                'meta_description' => 'Guida di emergenza per iPhone bagnato. I passi da seguire subito per salvare il tuo dispositivo dall\'acqua.',
                'date' => '2024-01-08',
                'category' => 'Guide',
                'image' => null,
                'content' => '<p>Il contatto con l\'acqua è uno degli incidenti più comuni per gli iPhone. Ecco cosa fare immediatamente...</p>',
            ],
            [
                'slug' => 'differenza-display-originale-compatibile-iphone',
                'title' => 'Display originale vs compatibile: qual è la differenza?',
                'excerpt' => 'Tutto quello che devi sapere sulla differenza tra display originali Apple e display di qualità OEM per iPhone.',
                'meta_title' => 'Display iPhone originale vs compatibile: differenze | iPhone Torino',
                'meta_description' => 'Confronto tra display originali Apple e display OEM per iPhone. Qualità, prezzo, garanzia: tutto quello che devi sapere.',
                'date' => '2023-12-20',
                'category' => 'Approfondimenti',
                'image' => null,
                'content' => '<p>Una delle domande più frequenti che riceviamo riguarda la differenza tra display originali Apple e display OEM...</p>',
            ],
        ];
    }
}
