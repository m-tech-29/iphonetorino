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
            'schema' => [
                '@context' => 'https://schema.org',
                '@type' => 'BlogPosting',
                'headline' => $post['title'],
                'description' => $post['meta_description'],
                'image' => $post['image'] ?? url('/images/og-image.jpg'),
                'datePublished' => $post['date'],
                'dateModified' => $post['date'],
                'author' => [
                    '@type' => 'Organization',
                    'name' => 'iPhone Torino - Riparazione iPhone Torino',
                ],
                'publisher' => [
                    '@type' => 'Organization',
                    'name' => 'iPhone Torino - Riparazione iPhone Torino',
                    'logo' => [
                        '@type' => 'ImageObject',
                        'url' => url('/images/og-image.jpg'),
                    ],
                ],
                'mainEntityOfPage' => [
                    '@type' => 'WebPage',
                    '@id' => url('/blog/' . $slug),
                ],
                'inLanguage' => 'it-IT',
            ],
        ];

        return view('blog.show', compact('post', 'seo'));
    }

    private function getSamplePosts(): array
    {
        return [
            [
                'slug' => 'batteria-gonfia-iphone-13-schermo-sollevato',
                'title' => 'Batteria gonfia iPhone 13 e schermo sollevato: cosa fare subito',
                'excerpt' => 'Schermo sollevato sul tuo iPhone 13? Probabilmente è la batteria gonfia. Scopri i rischi, cosa fare subito e quanto costa la sostituzione a Torino.',
                'meta_title' => 'Batteria Gonfia iPhone 13: Schermo Sollevato? Ecco Cosa Fare',
                'meta_description' => 'iPhone 13 con batteria gonfia e schermo sollevato? Non caricarlo: è pericoloso. Sostituzione urgente in 20-30 min a Torino a 65€. Chiama ora!',
                'date' => '2026-07-30',
                'category' => 'Guide',
                'image' => null,
                'content' => '
<div style="background-color:#fef3c7;border:1px solid #f59e0b;border-radius:8px;padding:1rem;margin-bottom:1.5rem;">
<h2 style="margin-top:0;">In breve</h2>
<p>Se lo schermo del tuo iPhone 13 si sta sollevando, nella maggior parte dei casi è la batteria gonfia che spinge il display verso l\'alto. Non è un difetto estetico: spegni subito il telefono, non caricarlo e portalo in laboratorio oggi stesso. La <a href="/servizi/sostituzione-batteria-iphone">sostituzione batteria iPhone a Torino</a> da noi richiede circa 30 minuti.</p>
</div>
<div style="background-color:#fef9c3;border:2px solid #eab308;border-radius:8px;padding:1rem;margin-bottom:1.5rem;">
<p style="margin:0;font-weight:bold;">⚠️ Non caricare l\'iPhone. Spegnilo e portalo in assistenza oggi.</p>
</div>
<h2>Perché la batteria dell\'iPhone 13 si gonfia e solleva lo schermo</h2>
<p>Le batterie agli ioni di litio (Li-ion) degli iPhone funzionano grazie a una reazione chimica tra elettrodi ed elettrolita. Con il tempo, soprattutto in presenza di calore, questa chimica si degrada: l\'elettrolita si decompone e produce gas che si accumulano all\'interno della cella. La batteria si gonfia e, non avendo spazio dove espandersi, spinge il componente più cedevole che ha davanti: il display, che si solleva dalla scocca.</p>
<p>Le cause più comuni del gonfiore sono:</p>
<ul>
<li><strong>Età della batteria:</strong> gli iPhone 13 sono usciti nel 2021, quindi nel 2026 molti esemplari hanno 4-5 anni di utilizzo alle spalle: siamo nel picco d\'incidenza di questo problema.</li>
<li><strong>Calore estivo:</strong> le alte temperature accelerano la degradazione chimica; lasciare il telefono in auto o al sole peggiora la situazione.</li>
<li><strong>Cicli di carica accumulati:</strong> Apple progetta le batterie per conservare l\'80% della capacità originale dopo 500 cicli completi di carica; oltre questa soglia l\'usura diventa più rapida.</li>
<li><strong>Caricabatterie scadenti:</strong> alimentatori non certificati possono erogare tensioni irregolari che stressano la batteria.</li>
<li><strong>Urti e cadute:</strong> un impatto può danneggiare la struttura interna della cella anche senza segni esterni.</li>
</ul>
<h2>Come riconoscere una batteria gonfia</h2>
<p>I segnali tipici sono:</p>
<ul>
<li>Una <strong>fessura visibile</strong> tra display e scocca;</li>
<li>Lo <strong>schermo sollevato da un lato</strong>, spesso quello sinistro;</li>
<li>Il telefono che <strong>dondola appoggiato sul tavolo</strong> (test dell\'oscillazione: appoggialo su una superficie piana e spingilo leggermente da un angolo: se oscilla, la scocca è deformata);</li>
<li>Il <strong>retro bombato</strong>;</li>
<li><strong>Surriscaldamento anomalo</strong> anche in uso leggero;</li>
<li><strong>Spegnimenti improvvisi</strong> con carica residua;</li>
<li>Un <strong>odore chimico dolciastro</strong> proveniente dal dispositivo.</li>
</ul>
<p>Per approfondire gli altri campanelli d\'allarme, consulta <a href="/blog/come-capire-se-batteria-iphone-va-sostituita">la nostra guida sui segnali di una batteria da sostituire</a>.</p>
<h2>È pericoloso?</h2>
<p>Sì, va preso sul serio, senza panico ma senza rimandare. Una batteria gonfia è una batteria danneggiata: il rischio di surriscaldamento e, nei casi peggiori, di incendio è reale, anche se raro. Inoltre la pressione del gonfiore rompe la guarnizione che garantisce l\'impermeabilità dell\'iPhone e può danneggiare schermo e componenti interni, in particolare i cavi flex del display che vengono tirati e piegati oltre il previsto.</p>
<p>Un dettaglio importante: le batterie al litio danneggiate o gonfie <strong>non possono essere trasportate in aereo</strong>, né in cabina né in stiva, secondo la normativa IATA sulle merci pericolose. Se hai un viaggio in programma, risolvi prima il problema.</p>
<p>Se il gonfiore ha già provocato danni ad altri componenti, scopri <a href="/modelli/riparazione-iphone-13">tutte le riparazioni per iPhone 13</a> che effettuiamo in laboratorio.</p>
<h2>Cosa fare subito (e cosa NON fare)</h2>
<p><strong>DA FARE:</strong></p>
<ul>
<li>Spegni completamente l\'iPhone (tieni premuti tasto laterale e volume, poi scorri per spegnere);</li>
<li>Scollegalo dal caricabatterie e da qualsiasi cavo;</li>
<li>Appoggialo su una superficie piana e non infiammabile (piano di lavoro, piastrelle, metallo);</li>
<li>Portalo in assistenza oggi stesso.</li>
</ul>
<p><strong>Come trasportarlo in sicurezza:</strong> non tenerlo in tasca né in borsa a contatto con il corpo, non lasciarlo in auto al caldo. Se possibile, riponilo in un contenitore rigido (una scatolina) e tienilo separato da altri oggetti.</p>
<p><strong>DA NON FARE:</strong></p>
<ul>
<li>Non forare, schiacciare o punzonare la batteria: il rischio di incendio immediato è altissimo;</li>
<li>Non caricarlo "un\'ultima volta" per fare il backup: è il momento più rischioso;</li>
<li>Non premere lo schermo per "richiuderlo": rischi di rompere il display e di perforare la batteria;</li>
<li>Non gettarlo nell\'indifferenziata: è un rifiuto speciale;</li>
<li>Non spedirlo per posta o corriere: una batteria danneggiata non può viaggiare nei normali circuiti di spedizione.</li>
</ul>
<h2>Quanto costa sostituire la batteria di un iPhone 13 a Torino</h2>
<div style="overflow-x:auto;">
<table style="width:100%;border-collapse:collapse;margin-bottom:1.5rem;">
<thead>
<tr style="background-color:#f5f5f4;">
<th style="border:1px solid #d6d3d1;padding:0.5rem;text-align:left;">Servizio</th>
<th style="border:1px solid #d6d3d1;padding:0.5rem;text-align:left;">Prezzo</th>
<th style="border:1px solid #d6d3d1;padding:0.5rem;text-align:left;">Tempi e condizioni</th>
</tr>
</thead>
<tbody>
<tr>
<td style="border:1px solid #d6d3d1;padding:0.5rem;"><strong>Il nostro laboratorio</strong></td>
<td style="border:1px solid #d6d3d1;padding:0.5rem;"><strong>65€</strong></td>
<td style="border:1px solid #d6d3d1;padding:0.5rem;">20-30 minuti, senza appuntamento, garanzia 12 mesi sul ricambio</td>
</tr>
<tr>
<td style="border:1px solid #d6d3d1;padding:0.5rem;">Centri autorizzati Apple</td>
<td style="border:1px solid #d6d3d1;padding:0.5rem;">~99€</td>
<td style="border:1px solid #d6d3d1;padding:0.5rem;">Tempi variabili, spesso qualche giorno</td>
</tr>
<tr>
<td style="border:1px solid #d6d3d1;padding:0.5rem;">Apple Store</td>
<td style="border:1px solid #d6d3d1;padding:0.5rem;">~99€</td>
<td style="border:1px solid #d6d3d1;padding:0.5rem;">Appuntamento necessario, tempi variabili</td>
</tr>
</tbody>
</table>
</div>
<p style="font-size:0.8rem;color:#6b7280;margin-top:-0.5rem;margin-bottom:1.5rem;">Prezzi rilevati a luglio 2026.</p>
<p>Se il display si è già incrinato per la pressione, valuta anche la <a href="/servizi/riparazione-schermo-iphone">riparazione schermo iPhone</a>.</p>
<p><strong>Salva il display:</strong> intervenire subito fa la differenza economica. Scegliendo di <a href="/servizi/sostituzione-batteria-iphone">sostituire subito la batteria del tuo iPhone 13</a> appena noti il sollevamento, paghi solo la batteria: 65€. Se aspetti, la pressione continua a spingere il display finché si crepa o scolla i cavi flex, e a quel punto l\'intervento diventa batteria + schermo, circa 180€.</p>
<h2>Come avviene la sostituzione nel nostro laboratorio</h2>
<ol>
<li><strong>Diagnosi:</strong> verifichiamo lo stato della batteria, del display e dei cavi flex prima di aprire;</li>
<li><strong>Apertura controllata:</strong> rimuoviamo lo schermo con strumenti e temperature adeguate, senza forzare;</li>
<li><strong>Estrazione sicura della batteria gonfia:</strong> la batteria danneggiata viene rimossa con tecniche specifiche che evitano piegature e forature;</li>
<li><strong>Installazione del ricambio di qualità:</strong> montiamo una batteria nuova testata, con capacità conforme all\'originale;</li>
<li><strong>Test completi + smaltimento RAEE:</strong> collaudiamo carica, autonomia e funzioni del telefono, e conferiamo la vecchia batteria allo smaltimento RAEE autorizzato.</li>
</ol>
<h2>FAQ</h2>
<h3>Posso continuare a usare o caricare l\'iPhone con la batteria gonfia?</h3>
<p>No. La carica è l\'operazione che genera più calore e stress sulla cella danneggiata: è il momento in cui il rischio di surriscaldamento e incendio è massimo. Spegni il telefono, non collegarlo ad alcun alimentatore e portalo in assistenza oggi stesso.</p>
<h3>La garanzia Apple copre la batteria gonfia?</h3>
<p>Raramente. Nel 2026 gli iPhone 13 sono fuori dalla garanzia standard di un anno, e la garanzia legale UE copre i difetti di conformità solo entro 2 anni dall\'acquisto. Un gonfiore che compare dopo 4-5 anni è considerato usura normale, quindi l\'intervento è quasi sempre a pagamento.</p>
<h3>Posso sostituire la batteria da solo?</h3>
<p>Lo sconsigliamo vivamente. Una batteria gonfia è instabile: basta piegarla o forarla per innescare un incendio difficile da spegnere. Servono strumenti, tecniche di estrazione e precauzioni specifiche che solo un laboratorio attrezzato può garantire in sicurezza.</p>
<h3>Quanto dura l\'intervento?</h3>
<p>Nel nostro laboratorio la sostituzione richiede 20-30 minuti e non serve appuntamento: entri, aspetti in sede ed esci con il telefono funzionante. Il collaudo finale è incluso nel tempo indicato.</p>
<h3>Devo sostituire anche lo schermo?</h3>
<p>Di solito no, se intervieni in tempo. Lo schermo sollevato ma integro torna in sede una volta rimossa la batteria gonfia. Serve il display nuovo solo se la pressione ha già causato crepe, macchie o danni ai cavi flex: lo verifichiamo in diagnosi prima di farti spendere nulla.</p>
<h3>Cosa fate della vecchia batteria?</h3>
<p>La consegniamo allo smaltimento RAEE autorizzato. Le batterie al litio sono rifiuti speciali: non vanno mai buttate nella spazzatura domestica. Con noi lo smaltimento corretto è incluso nel servizio, senza costi aggiuntivi.</p>
<h2>Vieni a trovarci a Torino</h2>
<p>Se il tuo iPhone 13 ha lo schermo sollevato, non aspettare: ogni giorno in più aumenta il rischio di danni al display. Passa direttamente nel nostro laboratorio in <strong>Via Roma 1, Torino</strong>: siamo aperti <strong>Lun-Ven 9:00-19:00 e Sabato 9:00-17:00</strong> (domenica chiuso) e non serve appuntamento. Se preferisci, chiamaci al <a href="tel:+393515022219">351 502 2219</a>, scrivici su <a href="https://wa.me/393515022219?text=Ciao,%20ho%20un%20iPhone%2013%20con%20la%20batteria%20gonfia" target="_blank" rel="noopener">WhatsApp</a> o richiedi prima un <a href="/preventivo">preventivo gratuito</a> online.</p>',
            ],
            [
                'slug' => 'come-capire-se-batteria-iphone-va-sostituita',
                'title' => 'Come capire se la batteria del tuo iPhone va sostituita',
                'excerpt' => 'Scopri i segnali che indicano che è ora di sostituire la batteria del tuo iPhone e come verificarne lo stato.',
                'meta_title' => 'Come capire se la batteria iPhone va sostituita | iPhone Torino',
                'meta_description' => 'Guida completa per capire quando sostituire la batteria iPhone. Sintomi, verifica stato batteria, consigli pratici.',
                'date' => '2024-01-15',
                'category' => 'Guide',
                'image' => null,
                'content' => '<p>La batteria è uno dei componenti più soggetti a usura dell\'iPhone. Con l\'uso quotidiano, la capacità si riduce progressivamente...</p>
<div style="background-color:#fef9c3;border:2px solid #eab308;border-radius:8px;padding:1rem;margin-top:1.5rem;">
<p style="margin:0;"><strong>⚠️ Se la batteria è gonfia</strong> e noti lo schermo che si solleva dalla scocca, non aspettare: è un problema urgente. Leggi subito cosa fare nella nostra guida dedicata alla <a href="/blog/batteria-gonfia-iphone-13-schermo-sollevato">batteria gonfia iPhone 13: cosa fare se lo schermo si solleva</a>.</p>
</div>',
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
