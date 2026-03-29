<?php

namespace App\Data;

class ZonesData
{
    public static function all(): array
    {
        return [
            [
                'slug' => 'riparazione-iphone-torino-centro',
                'title' => 'Riparazione iPhone Torino Centro',
                'meta_title' => 'Riparazione iPhone Torino Centro Storico | iPhone Torino',
                'meta_description' => 'Riparazione iPhone nel centro storico di Torino. Vicino a Piazza Castello, Via Roma, Porta Palazzo. Servizio rapido e professionale.',
                'h1' => 'Riparazione iPhone nel Centro di Torino',
                'content' => 'Sei nel centro storico di Torino e hai bisogno di riparare il tuo iPhone? Il nostro centro di assistenza è facilmente raggiungibile da Piazza Castello, Via Roma, Via Po e da tutto il centro della città. Offriamo un servizio rapido e professionale per tutti i residenti e i lavoratori della zona centrale torinese. Non devi spostarti lontano: portiamo la riparazione professionale nel cuore di Torino. Che tu sia in pausa pranzo vicino a Piazza San Carlo, stia passeggiando sotto i portici di Via Po o lavori vicino a Porta Nuova, puoi portarci il tuo iPhone e riaverlo riparato in poche ore. Torino Centro è il cuore pulsante della città, un intreccio di storia, cultura e vita moderna. I nostri tecnici capiscono l\'importanza di avere il tuo iPhone sempre funzionante, soprattutto in una zona così dinamica.',
                'areas' => ['Piazza Castello', 'Via Roma', 'Via Po', 'Piazza San Carlo', 'Porta Nuova', 'Quadrilatero Romano'],
            ],
            [
                'slug' => 'riparazione-iphone-mirafiori',
                'title' => 'Riparazione iPhone Mirafiori',
                'meta_title' => 'Riparazione iPhone Mirafiori Torino | iPhone Torino',
                'meta_description' => 'Riparazione iPhone nel quartiere Mirafiori di Torino. Servizio rapido, prezzi competitivi, garanzia 12 mesi. Raggiungeteci facilmente.',
                'h1' => 'Riparazione iPhone a Mirafiori, Torino',
                'content' => 'Abiti o lavori a Mirafiori e hai bisogno di riparare il tuo iPhone? Il nostro servizio di assistenza iPhone è facilmente accessibile anche dai quartieri Mirafiori Nord e Mirafiori Sud. Mirafiori è uno dei quartieri più grandi di Torino, storica sede dello stabilimento FIAT. Un quartiere in continua trasformazione che merita un servizio di riparazione iPhone all\'altezza. I residenti di Mirafiori possono raggiungere il nostro centro in pochi minuti con i mezzi pubblici o in auto. Offriamo gli stessi prezzi competitivi e la stessa qualità di servizio per tutti i clienti, indipendentemente da dove si trovino a Torino.',
                'areas' => ['Mirafiori Nord', 'Mirafiori Sud', 'Borgo San Paolo', 'Cenisia'],
            ],
            [
                'slug' => 'riparazione-iphone-santa-rita',
                'title' => 'Riparazione iPhone Santa Rita',
                'meta_title' => 'Riparazione iPhone Santa Rita Torino | iPhone Torino',
                'meta_description' => 'Riparazione iPhone nel quartiere Santa Rita di Torino. Tecnici certificati, intervento rapido, garanzia 12 mesi su tutti i modelli.',
                'h1' => 'Riparazione iPhone a Santa Rita, Torino',
                'content' => 'Il quartiere Santa Rita è una delle zone residenziali più popolate di Torino. I residenti di Santa Rita possono usufruire del nostro servizio di riparazione iPhone professionale con facilità. Il nostro centro è raggiungibile facilmente anche dal quartiere Santa Rita grazie ai mezzi pubblici torinesi. Offriamo un servizio di riparazione iPhone completo: dalla sostituzione dello schermo alla batteria, dalla fotocamera al connettore, siamo in grado di risolvere qualsiasi problema del vostro iPhone in tempi rapidi e con prezzi trasparenti. Santa Rita è un quartiere vivace con molti negozi e servizi, e il nostro centro di riparazione iPhone si inserisce perfettamente in questo contesto di qualità e professionalità.',
                'areas' => ['Santa Rita', 'Lingotto', 'Nizza Millefonti'],
            ],
            [
                'slug' => 'riparazione-iphone-san-salvario',
                'title' => 'Riparazione iPhone San Salvario',
                'meta_title' => 'Riparazione iPhone San Salvario Torino | iPhone Torino',
                'meta_description' => 'Riparazione iPhone nel quartiere San Salvario di Torino. Il quartiere giovane e dinamico merita un servizio iPhone all\'altezza.',
                'h1' => 'Riparazione iPhone a San Salvario, Torino',
                'content' => 'San Salvario è il quartiere più giovane e cosmopolita di Torino, ricco di locali, ristoranti e vita notturna. In un quartiere così dinamico, avere il telefono sempre funzionante è fondamentale. Il nostro centro di riparazione iPhone è facilmente raggiungibile da San Salvario, a pochi passi da Porta Nuova e dal Parco del Valentino. Gli abitanti di San Salvario apprezzano la qualità e la velocità del servizio – caratteristiche che il nostro centro offre ogni giorno. Che tu abbia rotto lo schermo dopo una serata con gli amici o la batteria si sia esaurita proprio nel momento sbagliato, il nostro team è pronto ad aiutarti.',
                'areas' => ['San Salvario', 'Porta Nuova', 'Parco del Valentino', 'Crocetta'],
            ],
            [
                'slug' => 'riparazione-iphone-aurora',
                'title' => 'Riparazione iPhone Aurora',
                'meta_title' => 'Riparazione iPhone Aurora Torino | iPhone Torino',
                'meta_description' => 'Riparazione iPhone nel quartiere Aurora di Torino. Zona Vanchiglia, Barriera di Milano. Servizio rapido e professionale.',
                'h1' => 'Riparazione iPhone nel Quartiere Aurora, Torino',
                'content' => 'Il quartiere Aurora e la zona Vanchiglia sono tra le aree più creative e in crescita di Torino. Un territorio in continua evoluzione che ospita artisti, startup e un tessuto sociale ricco. Per chi abita o lavora in zona Aurora, Vanchiglia o Barriera di Milano, il nostro centro di riparazione iPhone offre un servizio professionale e accessibile. La posizione centrale del nostro laboratorio permette di raggiungere agevolmente anche queste zone periferiche della città. Non lasciate che un iPhone rotto vi fermi nella vostra giornata creativa: portate il dispositivo da noi e lo rimettiamo in sesto in poche ore.',
                'areas' => ['Aurora', 'Vanchiglia', 'Barriera di Milano', 'Regio Parco'],
            ],
        ];
    }

    public static function findBySlug(string $slug): ?array
    {
        foreach (self::all() as $zone) {
            if ($zone['slug'] === $slug) {
                return $zone;
            }
        }
        return null;
    }
}
