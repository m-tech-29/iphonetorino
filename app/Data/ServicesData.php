<?php

namespace App\Data;

class ServicesData
{
    public static function all(): array
    {
        return [
            [
                'slug' => 'riparazione-schermo-iphone',
                'title' => 'Riparazione Schermo iPhone',
                'short_description' => 'Sostituzione display originale in 30 minuti. Garanzia 12 mesi.',
                'icon' => '📱',
                'price_from' => 69,
                'meta_title' => 'Riparazione Schermo iPhone Torino - Sostituzione Display | iPhone Torino',
                'meta_description' => 'Riparazione schermo iPhone a Torino in 30 minuti. Display originali, garanzia 12 mesi. Tutti i modelli iPhone. Prenota ora o chiamaci.',
                'h1' => 'Riparazione Schermo iPhone Torino',
                'content' => <<<CONTENT
Il display rotto è uno dei problemi più comuni per gli utenti iPhone. Che si tratti di una piccola crepa nell'angolo o di un display completamente frantumato, il nostro centro di riparazione a Torino è specializzato nella sostituzione dello schermo iPhone con componenti di alta qualità.

**Perché sceglierci per la riparazione dello schermo iPhone a Torino?**

Offriamo un servizio rapido e professionale che ti permette di avere il tuo iPhone come nuovo in tempi record. Il nostro team di tecnici certificati lavora ogni giorno per garantire riparazioni di qualità al miglior prezzo. Utilizziamo display di qualità OEM (Original Equipment Manufacturer) che garantiscono la stessa nitidezza, luminosità e sensibilità al tocco degli schermi originali Apple.

**Il processo di riparazione**

Quando porti il tuo iPhone nel nostro centro a Torino, i nostri tecnici effettuano prima una diagnosi completa del dispositivo per verificare che il problema riguardi esclusivamente lo schermo e non altri componenti interni. Dopodiché, procedono con la sostituzione in modo rapido e preciso.

La riparazione dello schermo iPhone richiede in media solo 30-45 minuti. Durante questo tempo puoi aspettare comodamente nel nostro negozio, situato nel cuore di Torino, oppure lasciare il dispositivo e tornare a ritirarlo più tardi.

**Qualità garantita**

Tutti i display che utilizziamo sono testati prima dell'installazione per garantire la massima qualità. La nostra garanzia di 12 mesi copre qualsiasi difetto del ricambio installato. Se dovesse presentarsi un problema relativo alla riparazione entro questo periodo, lo risolveremo gratuitamente.

**Preserviamo i tuoi dati**

A differenza di alcuni centri assistenza, noi non effettuiamo mai reset di fabbrica del dispositivo durante la sostituzione dello schermo. I tuoi dati, foto, app e contatti rimarranno intatti dopo la riparazione.

**Prezzi competitivi a Torino**

Offriamo i prezzi più competitivi della città senza compromettere la qualità. I nostri prezzi variano in base al modello di iPhone, e offriamo sempre un preventivo gratuito prima di procedere con qualsiasi riparazione.
CONTENT,
                'faq' => [
                    ['q' => 'Quanto tempo ci vuole per riparare lo schermo iPhone?', 'a' => 'La sostituzione del display iPhone richiede in media 30-45 minuti. In alcuni casi più complessi può richiedere fino a 1 ora.'],
                    ['q' => 'Perdere i dati durante la riparazione dello schermo?', 'a' => 'No, la sostituzione dello schermo non comporta la perdita dei dati. I vostri dati rimangono completamente intatti.'],
                    ['q' => 'Che garanzia offrite sullo schermo riparato?', 'a' => 'Offriamo una garanzia di 12 mesi su tutti i display sostituiti. La garanzia copre difetti del ricambio e problemi legati alla riparazione.'],
                    ['q' => 'Utilizzate display originali Apple?', 'a' => 'Utilizziamo display di qualità OEM di alta qualità che garantiscono le stesse prestazioni degli originali. Su richiesta è possibile utilizzare display originali Apple ricondizionati.'],
                ],
                'pricing' => [
                    ['model' => 'iPhone 16 Pro Max', 'price' => 228],
                    ['model' => 'iPhone 16 Pro', 'price' => 204],
                    ['model' => 'iPhone 16 Plus', 'price' => 194],
                    ['model' => 'iPhone 16', 'price' => 180],
                    ['model' => 'iPhone 15 Pro Max', 'price' => 216],
                    ['model' => 'iPhone 15 Pro', 'price' => 192],
                    ['model' => 'iPhone 15 Plus', 'price' => 182],
                    ['model' => 'iPhone 15', 'price' => 168],
                    ['model' => 'iPhone 14 Pro Max', 'price' => 204],
                    ['model' => 'iPhone 14 Pro', 'price' => 180],
                    ['model' => 'iPhone 14 Plus', 'price' => 170],
                    ['model' => 'iPhone 14', 'price' => 156],
                    ['model' => 'iPhone 13 Pro Max', 'price' => 192],
                    ['model' => 'iPhone 13 Pro', 'price' => 168],
                    ['model' => 'iPhone 13', 'price' => 144],
                    ['model' => 'iPhone 13 mini', 'price' => 132],
                    ['model' => 'iPhone 12 Pro Max', 'price' => 180],
                    ['model' => 'iPhone 12 Pro', 'price' => 156],
                    ['model' => 'iPhone 12', 'price' => 132],
                    ['model' => 'iPhone 12 mini', 'price' => 120],
                    ['model' => 'iPhone 11 Pro Max', 'price' => 168],
                    ['model' => 'iPhone 11 Pro', 'price' => 144],
                    ['model' => 'iPhone 11', 'price' => 120],
                    ['model' => 'iPhone XS Max', 'price' => 129],
                    ['model' => 'iPhone XS', 'price' => 109],
                    ['model' => 'iPhone X', 'price' => 99],
                    ['model' => 'iPhone XR', 'price' => 99],
                    ['model' => 'iPhone 8 Plus', 'price' => 79],
                    ['model' => 'iPhone 8', 'price' => 69],
                    ['model' => 'iPhone SE (2020 / 2022)', 'price' => 69],
                ],
            ],
            [
                'slug' => 'sostituzione-batteria-iphone',
                'title' => 'Sostituzione Batteria iPhone',
                'short_description' => 'Nuova vita al tuo iPhone. Batteria certificata con garanzia.',
                'icon' => '🔋',
                'price_from' => 49,
                'meta_title' => 'Sostituzione Batteria iPhone Torino - Ricarica Veloce Ripristinata | iPhone Torino',
                'meta_description' => 'Sostituzione batteria iPhone a Torino. Ripristina l\'autonomia del tuo iPhone in 20-30 minuti. Batterie certificate, garanzia 12 mesi. Tutti i modelli.',
                'h1' => 'Sostituzione Batteria iPhone Torino',
                'content' => <<<CONTENT
La batteria del tuo iPhone si scarica troppo velocemente? Il tuo iPhone si spegne improvvisamente anche con percentuale di carica residua? Questi sono segnali chiari che è ora di sostituire la batteria. Nel nostro centro di riparazione a Torino, eseguiamo la sostituzione della batteria iPhone in soli 20 minuti.

**Quando è necessario sostituire la batteria?**

La batteria degli iPhone è progettata per mantenere fino all'80% della sua capacità originale dopo 500 cicli di ricarica completi. Se il tuo iPhone ha più di 2 anni o noti un calo significativo dell'autonomia, è probabile che la batteria sia deteriorata.

Puoi verificare lo stato della tua batteria andando in Impostazioni > Batteria > Stato della batteria e ricarica. Se la percentuale è inferiore all'80%, Apple stessa consiglia la sostituzione.

**Sintomi di una batteria esaurita:**
- L'iPhone si scarica molto rapidamente
- Il dispositivo si spegne improvvisamente anche al 20-30% di carica
- Il telefono si surriscalda durante l'utilizzo
- Le prestazioni del dispositivo sono rallentate (funzione di gestione delle prestazioni di Apple)
- La batteria si rigonfia (in questo caso è urgente portare il dispositivo in riparazione)

**Il nostro servizio a Torino**

Utilizziamo esclusivamente batterie di alta qualità con celle certificate che garantiscono la stessa autonomia di una batteria originale Apple. La sostituzione richiede circa 20-30 minuti e viene eseguita con strumenti professionali per evitare qualsiasi danno al dispositivo.

**Garanzia e qualità**

Ogni batteria installata viene testata con software professionale per verificarne la qualità e la capacità effettiva. Offriamo 12 mesi di garanzia su ogni sostituzione di batteria.
CONTENT,
                'faq' => [
                    ['q' => 'Quanto dura la sostituzione della batteria iPhone?', 'a' => 'La sostituzione della batteria iPhone richiede circa 20-30 minuti. Puoi aspettare nel nostro negozio mentre eseguiamo la riparazione.'],
                    ['q' => 'Come faccio a sapere se devo cambiare la batteria?', 'a' => 'Vai in Impostazioni > Batteria > Stato della batteria. Se la capacità è inferiore all\'80%, Apple consiglia la sostituzione.'],
                    ['q' => 'La sostituzione della batteria cancella i dati?', 'a' => 'No, la sostituzione della batteria non comporta alcuna perdita di dati. Tutti i vostri dati rimangono intatti.'],
                    ['q' => 'Che tipo di batterie utilizzate?', 'a' => 'Utilizziamo batterie con celle certificate di alta qualità che garantiscono la stessa autonomia delle batterie originali Apple. Offriamo anche batterie originali Apple su richiesta.'],
                ],
                'pricing' => [
                    ['model' => 'iPhone 16 Pro Max / 16 Pro', 'price' => 89],
                    ['model' => 'iPhone 16 / 16 Plus', 'price' => 79],
                    ['model' => 'iPhone 15 Pro Max / 15 Pro', 'price' => 79],
                    ['model' => 'iPhone 15 / 15 Plus', 'price' => 69],
                    ['model' => 'iPhone 14 Pro Max / 14 Pro', 'price' => 69],
                    ['model' => 'iPhone 14 / 14 Plus', 'price' => 59],
                    ['model' => 'iPhone 13', 'price' => 65],
                    ['model' => 'iPhone 13 Pro Max / 13 Pro / 13 mini', 'price' => 59],
                    ['model' => 'iPhone 12 Pro Max / 12 Pro / 12 / 12 mini', 'price' => 55],
                    ['model' => 'iPhone 11 Pro Max / 11 Pro / 11', 'price' => 55],
                    ['model' => 'iPhone X / XS / XS Max / XR', 'price' => 55],
                    ['model' => 'iPhone 8 Plus / 8 / 7 Plus / 7', 'price' => 49],
                    ['model' => 'iPhone 6S Plus / 6S / 6 Plus / 6', 'price' => 49],
                ],
            ],
            [
                'slug' => 'riparazione-fotocamera-iphone',
                'title' => 'Riparazione Fotocamera iPhone',
                'short_description' => 'Fotocamera rotta o sfocata? La ripariamo in giornata.',
                'icon' => '📷',
                'price_from' => 79,
                'meta_title' => 'Riparazione Fotocamera iPhone Torino - Foto Nitide di Nuovo | iPhone Torino',
                'meta_description' => 'Riparazione fotocamera iPhone a Torino. Fotocamera posteriore e frontale. Diagnosi gratuita, garanzia 12 mesi. Riparazione in giornata.',
                'h1' => 'Riparazione Fotocamera iPhone Torino',
                'content' => <<<CONTENT
La fotocamera del tuo iPhone è fondamentale per catturare i momenti più importanti della vita. Quando smette di funzionare correttamente, è frustrante non poter scattare foto nitide. Il nostro centro di riparazione a Torino è specializzato nella riparazione di tutti i tipi di problemi alla fotocamera iPhone.

**Problemi comuni alla fotocamera iPhone che ripariamo:**

- **Fotocamera sfocata**: Le foto vengono mosse o sfocate anche con buona illuminazione
- **Vetro della fotocamera rotto**: Il vetro protettivo del modulo fotocamera è incrinato o frantumato
- **Fotocamera posteriore non funziona**: L'app fotocamera si apre ma mostra uno schermo nero
- **Fotocamera frontale non funziona**: I selfie non sono possibili o FaceTime non funziona
- **Flash non funziona**: Il flash LED non si attiva quando necessario
- **Zoom ottico difettoso**: Nei modelli Pro il teleobiettivo o grandangolo presenta problemi
- **Autofocus non funziona**: La fotocamera non mette a fuoco automaticamente

**Diagnosi gratuita**

Prima di procedere con qualsiasi riparazione, effettuiamo una diagnosi gratuita per identificare esattamente il problema. In alcuni casi, un semplice reset delle impostazioni può risolvere problemi software della fotocamera. Se invece si tratta di un guasto hardware, vi forniremo un preventivo chiaro e trasparente.

**Riparazione fotocamera iPhone a Torino: qualità e velocità**

Il nostro laboratorio è dotato di attrezzatura professionale per la sostituzione dei moduli fotocamera iPhone, inclusi i sofisticati sistemi multi-camera degli iPhone Pro. Utilizziamo componenti di qualità testati per garantire che la fotocamera torni a funzionare come nuova.
CONTENT,
                'faq' => [
                    ['q' => 'Perché la mia fotocamera iPhone è sfocata?', 'a' => 'La fotocamera sfocata può essere causata da sporco sul vetro, dal vetro rotto, da problemi all\'obiettivo o al modulo OIS (stabilizzazione ottica). Portate il dispositivo per una diagnosi gratuita.'],
                    ['q' => 'Quanto costa riparare la fotocamera iPhone?', 'a' => 'Il costo dipende dal modello e dal tipo di problema. I prezzi partono da 79€. Offriamo sempre un preventivo gratuito prima di procedere.'],
                    ['q' => 'Possono riparare sia la fotocamera frontale che quella posteriore?', 'a' => 'Sì, ripariamo entrambe le fotocamere. Per gli iPhone Pro ripariamo anche il sistema multi-camera con teleobiettivo e grandangolo.'],
                    ['q' => 'Quanto tempo richiede la riparazione della fotocamera?', 'a' => 'In genere la riparazione richiede 1-2 ore. In alcuni casi più complessi (come i sistemi multi-camera degli iPhone Pro) può richiedere alcune ore in più.'],
                ],
                'pricing' => [
                    ['model' => 'iPhone 16 Pro Max (sistema fotocamera)', 'price' => 199],
                    ['model' => 'iPhone 16 Pro (sistema fotocamera)', 'price' => 179],
                    ['model' => 'iPhone 16 (fotocamera posteriore)', 'price' => 139],
                    ['model' => 'iPhone 15 Pro Max (sistema fotocamera)', 'price' => 189],
                    ['model' => 'iPhone 15 Pro (sistema fotocamera)', 'price' => 169],
                    ['model' => 'iPhone 15 (fotocamera posteriore)', 'price' => 129],
                    ['model' => 'iPhone 14 Pro (sistema fotocamera)', 'price' => 159],
                    ['model' => 'iPhone 14 (fotocamera posteriore)', 'price' => 119],
                    ['model' => 'iPhone 13 Pro (sistema fotocamera)', 'price' => 149],
                    ['model' => 'iPhone 13 (fotocamera posteriore)', 'price' => 109],
                    ['model' => 'iPhone 12 Pro (fotocamera)', 'price' => 129],
                    ['model' => 'iPhone 12 (fotocamera)', 'price' => 99],
                    ['model' => 'iPhone 11 Pro (fotocamera)', 'price' => 119],
                    ['model' => 'iPhone 11 (fotocamera)', 'price' => 89],
                    ['model' => 'iPhone X / XS (fotocamera)', 'price' => 79],
                ],
            ],
            [
                'slug' => 'riparazione-connettore-iphone',
                'title' => 'Riparazione Connettore iPhone',
                'short_description' => 'Lightning o USB-C difettoso? Lo ripariamo in 45 minuti.',
                'icon' => '🔌',
                'price_from' => 59,
                'meta_title' => 'Riparazione Connettore iPhone Torino - Lightning & USB-C | iPhone Torino',
                'meta_description' => 'Riparazione connettore Lightning e USB-C iPhone a Torino. iPhone che non si carica? Lo ripariamo in 45 minuti con garanzia 12 mesi.',
                'h1' => 'Riparazione Connettore iPhone Torino',
                'content' => <<<CONTENT
Il connettore di ricarica è un componente fondamentale dell'iPhone. Con l'uso quotidiano, il connettore Lightning (nei modelli fino a iPhone 14) o USB-C (negli iPhone 15 e successivi) può deteriorarsi, rompersi o accumularsi di polvere e detriti, causando problemi di ricarica.

**Problemi comuni al connettore iPhone che ripariamo:**

- Il cavo di ricarica non si connette saldamente
- L'iPhone si carica solo in alcune posizioni del cavo
- L'iPhone non si carica affatto
- Il connettore è visibilmente danneggiato o piegato
- Problemi con la sincronizzazione via cavo
- Il connettore emette scintille durante la ricarica

**Prima di venire da noi: prova questi passaggi**

A volte il problema non è il connettore hardware ma semplicemente sporco o detriti accumulati nella porta. Prova a pulire delicatamente la porta con uno stuzzicadenti o un pennellino morbido. Se il problema persiste, il connettore potrebbe essere danneggiato e richiedere sostituzione.

**Il nostro servizio**

La sostituzione del connettore richiede circa 45-60 minuti. Utilizziamo connettori di ricambio di alta qualità compatibili con tutti i modelli iPhone. La garanzia di 12 mesi copre qualsiasi difetto del ricambio installato.
CONTENT,
                'faq' => [
                    ['q' => 'Come capisco se il mio connettore iPhone è rotto?', 'a' => 'Se il cavo non si inserisce bene, l\'iPhone carica solo in alcune posizioni, o non si carica affatto, è probabile che il connettore sia danneggiato. Portatelo da noi per una diagnosi gratuita.'],
                    ['q' => 'Quanto costa la riparazione del connettore iPhone?', 'a' => 'I prezzi partono da 59€ per i modelli più vecchi. Offriamo preventivo gratuito prima di procedere.'],
                    ['q' => 'La riparazione del connettore comporta perdita di dati?', 'a' => 'No, la sostituzione del connettore non comporta alcuna perdita di dati.'],
                    ['q' => 'Riparate anche connettori USB-C degli iPhone 15?', 'a' => 'Sì, ripariamo sia i connettori Lightning degli iPhone fino al 14 che i connettori USB-C degli iPhone 15 e successivi.'],
                ],
                'pricing' => [
                    ['model' => 'iPhone 16 / 16 Plus / 16 Pro / 16 Pro Max (USB-C)', 'price' => 89],
                    ['model' => 'iPhone 15 / 15 Plus / 15 Pro / 15 Pro Max (USB-C)', 'price' => 85],
                    ['model' => 'iPhone 14 / 14 Plus / 14 Pro / 14 Pro Max (Lightning)', 'price' => 79],
                    ['model' => 'iPhone 13 series (Lightning)', 'price' => 72],
                    ['model' => 'iPhone 12 series (Lightning)', 'price' => 69],
                    ['model' => 'iPhone 11 series (Lightning)', 'price' => 65],
                    ['model' => 'iPhone X / XS / XR (Lightning)', 'price' => 65],
                    ['model' => 'iPhone 8 / 8 Plus / 7 / 7 Plus (Lightning)', 'price' => 59],
                ],
            ],
            [
                'slug' => 'riparazione-danni-acqua-iphone',
                'title' => 'Riparazione Danni da Acqua iPhone',
                'short_description' => 'iPhone caduto in acqua? Interveniamo subito. Diagnosi gratuita.',
                'icon' => '💧',
                'price_from' => 79,
                'meta_title' => 'Riparazione Danni Acqua iPhone Torino - Salviamo il Tuo iPhone | iPhone Torino',
                'meta_description' => 'iPhone caduto in acqua? Riparazione danni da acqua iPhone a Torino. Intervento rapido, pulizia ultrasonica, recupero dati. Diagnosi gratuita.',
                'h1' => 'Riparazione Danni da Acqua iPhone Torino',
                'content' => <<<CONTENT
Il tuo iPhone è caduto in acqua? Anche se i moderni iPhone vantano certificazioni di resistenza all'acqua (IP67 o IP68), questa protezione si riduce nel tempo e non copre tutti i tipi di liquidi. Lascia perdere il riso – portaci il tuo iPhone il prima possibile!

**Cosa fare subito quando l'iPhone cade in acqua:**

1. **Spegni immediatamente il dispositivo** – Non provare ad accenderlo per verificare se funziona
2. **Non caricare il telefono** – Applicare corrente a un dispositivo bagnato può causare cortocircuiti
3. **Non usare il phon** – Il calore può danneggiare ulteriormente i componenti
4. **Porta il dispositivo da noi il prima possibile** – Ogni minuto conta

**Il nostro processo di riparazione per danni da acqua:**

1. **Diagnosi completa**: Analisi visiva e funzionale di tutti i componenti
2. **Pulizia ultrasonica**: Utilizziamo bagni ultrasonici per rimuovere i depositi di ossido e corrosione dai componenti
3. **Asciugatura professionale**: Camera di essiccazione con controllo della temperatura
4. **Test completo**: Verifica di tutte le funzioni del dispositivo dopo la pulizia
5. **Sostituzione componenti**: Se necessario, sostituiamo i componenti irrimediabilmente danneggiati

**Importante:** Il risultato dipende molto dall'entità del danno e da quanto tempo il dispositivo è rimasto in contatto con il liquido. Prima ci portate il dispositivo, maggiori sono le possibilità di salvarlo completamente.
CONTENT,
                'faq' => [
                    ['q' => 'Il mio iPhone è certificato IP68, perché si è danneggiato con l\'acqua?', 'a' => 'La certificazione IP68 garantisce resistenza all\'acqua per un certo tempo e profondità, ma si riduce con l\'usura del dispositivo. Inoltre non copre tutti i tipi di liquidi (es. acqua salata, cloro, bevande zuccherate).'],
                    ['q' => 'Quanto tempo ho per portare l\'iPhone dopo il contatto con l\'acqua?', 'a' => 'Prima è meglio. Idealmente entro poche ore. Più si aspetta, più la corrosione si diffonde ai componenti interni.'],
                    ['q' => 'Riuscirete sicuramente a salvare il mio iPhone?', 'a' => 'Non possiamo garantire un risultato al 100% senza prima ispezionare il dispositivo. Offriamo una diagnosi gratuita per valutare le possibilità di recupero.'],
                    ['q' => 'Quanto costa la riparazione per danni da acqua?', 'a' => 'Il costo dipende dall\'entità del danno. La diagnosi è sempre gratuita. Il preventivo vi viene fornito prima di procedere con qualsiasi intervento a pagamento.'],
                ],
                'pricing' => [
                    ['model' => 'Diagnosi danni acqua (tutti i modelli)', 'price' => 0],
                    ['model' => 'Pulizia ultrasonica + riparazione base', 'price' => 79],
                    ['model' => 'Pulizia + sostituzione componenti minori', 'price' => 129],
                    ['model' => 'Riparazione completa (dipende dal modello)', 'price' => 149],
                ],
            ],
            [
                'slug' => 'riparazione-software-iphone',
                'title' => 'Riparazione Software iPhone',
                'short_description' => 'iPhone bloccato, lento o con iOS corrotto? Lo ripristiniamo.',
                'icon' => '⚙️',
                'price_from' => 39,
                'meta_title' => 'Riparazione Software iPhone Torino - Ripristino iOS | iPhone Torino',
                'meta_description' => 'Riparazione problemi software iPhone a Torino. iPhone bloccato, loop di riavvio, iOS corrotto, recupero dati. Intervento rapido da 39€.',
                'h1' => 'Riparazione Software iPhone Torino',
                'content' => <<<CONTENT
Non tutti i problemi dell'iPhone sono hardware. Molti malfunzionamenti sono causati da problemi software che possono essere risolti senza sostituire alcun componente fisico. Il nostro centro di riparazione a Torino offre servizi professionali di riparazione software iPhone.

**Problemi software iPhone che risolviamo:**

- **Loop di riavvio**: L'iPhone si riavvia continuamente e non si avvia completamente
- **Recovery mode**: Il dispositivo è bloccato in modalità di recupero
- **DFU mode**: Il dispositivo è bloccato in modalità DFU
- **iPhone bloccato**: Schermata di blocco con pin dimenticato
- **iOS corrotto**: Il sistema operativo non funziona correttamente dopo un aggiornamento
- **App che si bloccano**: Crash frequenti delle applicazioni
- **iPhone lento**: Prestazioni degradate nel tempo
- **Problemi con Face ID**: Errori di configurazione del riconoscimento facciale
- **Errori di attivazione**: Problemi con l'attivazione dell'iPhone dopo il ripristino
- **Recupero dati**: Recupero di dati da iPhone non funzionanti

**Il nostro approccio**

Prima di procedere con qualsiasi intervento, effettuiamo una diagnosi approfondita per identificare la causa del problema. In molti casi riusciamo a risolvere i problemi software senza perdita di dati. Nei casi in cui sia necessario un ripristino completo, cerchiamo prima di recuperare il backup.
CONTENT,
                'faq' => [
                    ['q' => 'Posso perdere i dati con la riparazione software?', 'a' => 'Dipende dal tipo di problema. Quando possibile, effettuiamo sempre un backup dei dati prima di procedere. Vi informeremo in anticipo se esiste il rischio di perdita dati.'],
                    ['q' => 'Riuscite a sbloccare un iPhone con PIN dimenticato?', 'a' => 'Possiamo ripristinare un iPhone bloccato tramite iTunes/Finder, ma questo comporta la cancellazione dei dati. Se avete un backup iCloud o iTunes, possiamo ripristinare i dati dopo lo sblocco.'],
                    ['q' => 'Quanto tempo richiede la riparazione software?', 'a' => 'La maggior parte dei problemi software vengono risolti in 1-2 ore. Alcuni problemi più complessi possono richiedere più tempo.'],
                    ['q' => 'Riuscite a recuperare i dati da un iPhone rotto?', 'a' => 'In molti casi sì. Offriamo servizi di recupero dati da iPhone con problemi hardware o software. La riuscita dipende dal tipo di danno.'],
                ],
                'pricing' => [
                    ['model' => 'Diagnosi software (tutti i modelli)', 'price' => 0],
                    ['model' => 'Ripristino iOS / Uscita da recovery mode', 'price' => 39],
                    ['model' => 'Ripristino completo con backup dati', 'price' => 59],
                    ['model' => 'Recupero dati da iPhone non funzionante', 'price' => 89],
                    ['model' => 'Rimozione blocco iCloud (con prove proprietà)', 'price' => 49],
                ],
            ],
            [
                'slug' => 'sostituzione-vetro-iphone',
                'title' => 'Sostituzione Vetro Posteriore iPhone',
                'short_description' => 'Vetro posteriore rotto? Sostituzione laser precisa in 1 ora.',
                'icon' => '🔧',
                'price_from' => 59,
                'meta_title' => 'Sostituzione Vetro Posteriore iPhone Torino | iPhone Torino',
                'meta_description' => 'Sostituzione vetro posteriore iPhone a Torino con tecnica laser. Tutti i modelli iPhone 8-16. Garanzia 12 mesi. Prenota subito.',
                'h1' => 'Sostituzione Vetro Posteriore iPhone Torino',
                'content' => <<<CONTENT
Il vetro posteriore degli iPhone moderni è un elemento elegante ma fragile. Una caduta può causare crepe o frantumarlo completamente. La sostituzione del vetro posteriore richiede attrezzatura specializzata e tecnici esperti.

**La tecnologia laser per la sostituzione del vetro**

Per gli iPhone dall'8 in poi, il vetro posteriore è incollato al telaio con un adesivo molto resistente. La tecnica tradizionale richiedeva la sostituzione completa dello scocca, con costi elevati. Oggi utilizziamo macchinari laser professionali che separano il vetro dal telaio in modo preciso, permettendo di sostituire solo il vetro a un costo molto inferiore.

**Vantaggi della sostituzione laser:**

- Costo significativamente inferiore rispetto alla sostituzione completa della scocca
- Il colore e la finitura originale dell'iPhone vengono mantenuti
- La garanzia Apple non viene compromessa (a differenza della sostituzione completa)
- Risultato estetico eccellente

**Colori disponibili**

Abbiamo disponibili vetri posteriori in tutti i colori originali Apple per i principali modelli iPhone. In caso di colori meno comuni, vi informeremo in anticipo sui tempi di approvvigionamento.
CONTENT,
                'faq' => [
                    ['q' => 'Quanto tempo richiede la sostituzione del vetro posteriore?', 'a' => 'Con la nostra tecnica laser, la sostituzione richiede circa 1-2 ore. Per alcuni modelli può richiedere fino a 3 ore.'],
                    ['q' => 'È necessario sostituire tutto il telaio?', 'a' => 'No! Grazie alla nostra tecnica laser, sostituiamo solo il vetro, non l\'intera scocca. Questo riduce significativamente i costi.'],
                    ['q' => 'Il vetro posteriore rotto può causare altri danni?', 'a' => 'Sì, un vetro rotto espone l\'interno dell\'iPhone a polvere e umidità. Consigliamo di ripararlo il prima possibile.'],
                    ['q' => 'Avete il mio colore iPhone?', 'a' => 'Abbiamo disponibili i colori più comuni. Per colori speciali o limitati, contattateci in anticipo per verificare la disponibilità.'],
                ],
                'pricing' => [
                    ['model' => 'iPhone 16 Pro Max / 16 Pro', 'price' => 119],
                    ['model' => 'iPhone 16 / 16 Plus', 'price' => 99],
                    ['model' => 'iPhone 15 Pro Max / 15 Pro', 'price' => 109],
                    ['model' => 'iPhone 15 / 15 Plus', 'price' => 89],
                    ['model' => 'iPhone 14 Pro Max / 14 Pro', 'price' => 99],
                    ['model' => 'iPhone 14 / 14 Plus', 'price' => 79],
                    ['model' => 'iPhone 13 Pro Max / 13 Pro / 13 / 13 mini', 'price' => 79],
                    ['model' => 'iPhone 12 Pro Max / 12 Pro / 12 / 12 mini', 'price' => 69],
                    ['model' => 'iPhone 11 Pro Max / 11 Pro / 11', 'price' => 69],
                    ['model' => 'iPhone X / XS / XS Max / XR', 'price' => 65],
                    ['model' => 'iPhone 8 Plus / 8', 'price' => 59],
                ],
            ],
            [
                'slug' => 'riparazione-speaker-microfono-iphone',
                'title' => 'Riparazione Speaker e Microfono iPhone',
                'short_description' => 'Audio distorto, assente o microfono che non funziona.',
                'icon' => '🔊',
                'price_from' => 49,
                'meta_title' => 'Riparazione Speaker Microfono iPhone Torino | iPhone Torino',
                'meta_description' => 'Riparazione speaker e microfono iPhone a Torino. Audio assente, distorto, microfono non funziona. Diagnosi gratuita, garanzia 12 mesi.',
                'h1' => 'Riparazione Speaker e Microfono iPhone Torino',
                'content' => <<<CONTENT
Problemi audio sul tuo iPhone? Che si tratti dello speaker che non emette suono, dell'audio distorto durante le telefonate, o del microfono che non registra la tua voce, i nostri tecnici a Torino sono in grado di diagnosticare e risolvere qualsiasi problema audio del tuo iPhone.

**Problemi audio che ripariamo:**

- **Speaker principale non funziona**: Nessun suono dalla musica, video o notifiche
- **Auricolare del telefono**: Non si sente il proprio interlocutore durante le chiamate
- **Microfono superiore non funziona**: L'altra persona non vi sente durante le chiamate
- **Microfono inferiore**: Problemi con registrazioni video o Siri
- **Audio distorto**: Suono gracchiante, metallico o distorto dallo speaker
- **Volume ridotto**: L'audio è significativamente più basso del normale nonostante il volume al massimo

**Diagnosi prima della riparazione**

Prima di procedere, i nostri tecnici effettuano test approfonditi per distinguere problemi hardware (speaker o microfono fisicamente danneggiati) da problemi software (configurazioni errate, cache del sistema audio). Spesso problemi apparenti di speaker si risolvono con una semplice pulizia degli altoparlanti o un reset delle impostazioni audio.
CONTENT,
                'faq' => [
                    ['q' => 'Come posso testare lo speaker del mio iPhone?', 'a' => 'Apri l\'app Musica e riproduci un brano con il volume al massimo. Se non senti suono o è molto distorto, lo speaker potrebbe essere danneggiato.'],
                    ['q' => 'La polvere può danneggiare lo speaker iPhone?', 'a' => 'Sì, l\'accumulo di polvere nella griglia dello speaker può ridurre significativamente la qualità audio. In molti casi una pulizia professionale risolve il problema.'],
                    ['q' => 'Quanto costa la riparazione dello speaker iPhone?', 'a' => 'I prezzi partono da 49€. La diagnosi è sempre gratuita e vi forniamo un preventivo prima di procedere.'],
                    ['q' => 'Riparate anche il microfono AirPods?', 'a' => 'Ci specializziamo esclusivamente in riparazioni iPhone. Per AirPods vi consigliamo di contattare direttamente Apple.'],
                ],
                'pricing' => [
                    ['model' => 'iPhone 16 / 15 / 14 Pro Max/Pro (speaker)', 'price' => 79],
                    ['model' => 'iPhone 16 / 15 / 14 (speaker)', 'price' => 69],
                    ['model' => 'iPhone 13 series (speaker)', 'price' => 65],
                    ['model' => 'iPhone 12 / 11 series (speaker)', 'price' => 59],
                    ['model' => 'iPhone X / XS / XR (speaker)', 'price' => 55],
                    ['model' => 'iPhone 8 / 7 / 6 (speaker)', 'price' => 49],
                    ['model' => 'Microfono (tutti i modelli)', 'price' => 49],
                ],
            ],
        ];
    }

    public static function findBySlug(string $slug): ?array
    {
        foreach (self::all() as $service) {
            if ($service['slug'] === $slug) {
                return $service;
            }
        }
        return null;
    }
}
