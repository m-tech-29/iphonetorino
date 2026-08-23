import fs from "node:fs";
import path from "node:path";
import {
  AlignmentType, Document, Footer, Header, HeadingLevel,
  ImportedXmlComponent, Packer, PageNumber, Paragraph,
  ShadingType, Table, TableCell, TableRow, TextRun, WidthType,
  convertInchesToTwip,
} from "docx";

const outputPath = process.argv[2];
if (!outputPath) throw new Error("Usage: node create.js /absolute/path/output.docx");

const outputDir = path.dirname(outputPath);
fs.mkdirSync(outputDir, { recursive: true });

const T = String.raw;
const title = T`VETRINO FOTOCAMERA iPHONE: Strategia SEO Programmatica`;
const subtitle = T`Intercettare "quanto costa" e "dove riparare" per TUTTI i modelli iPhone — da iPhone 8 a iPhone 17 Pro Max`;

const palette = {
  dark: "0D47A1", primary: "1565C0", light: "64B5F6",
  border: "BBDEFB", fill: "E3F2FD", red: "B71C1C",
  green: "1B5E20", orange: "E65100", gold: "F9A825",
};

const font = { name: "Calibri", eastAsia: "SimSun" };

const run = (text, options = {}) => new TextRun({ text, font, size: 22, ...options });
const para = (children, options = {}) => new Paragraph({
  spacing: { after: 120, line: 276 },
  ...options,
  children: Array.isArray(children) ? children : [children],
});
const p = (text, options = {}) => para(run(text), { indent: { firstLine: convertInchesToTwip(0.25) }, ...options });
const h1 = (text) => para(run(text, { bold: true, size: 32, color: palette.dark }), {
  heading: HeadingLevel.HEADING_1, spacing: { before: 400, after: 200 },
});
const h2 = (text) => para(run(text, { bold: true, size: 28, color: palette.primary }), {
  heading: HeadingLevel.HEADING_2, spacing: { before: 320, after: 160 },
});
const h3 = (text) => para(run(text, { bold: true, size: 24, color: palette.primary }), {
  heading: HeadingLevel.HEADING_3, spacing: { before: 240, after: 120 },
});
const bullet = (text) => para(run("• " + text), { indent: { left: convertInchesToTwip(0.3) } });
const note = (text) => para(run(text, { italics: true, color: palette.light, size: 20 }), { spacing: { after: 80 } });
const warn = (text) => para(run("⚠️  " + text, { bold: true, color: palette.red }), { spacing: { before: 80, after: 80 } });
const tip = (text) => para(run("💡 " + text, { color: palette.green }), { spacing: { before: 80, after: 80 } });

const cell = (text, options = {}) => new TableCell({
  children: [para(run(text, { size: 20 }))],
  margins: { top: 80, bottom: 80, left: 100, right: 100 },
  ...options,
});

const xmlEscape = (value) => String(value)
  .replaceAll("&", "&amp;")
  .replaceAll("<", "&lt;")
  .replaceAll(">", "&gt;")
  .replaceAll('"', "&quot;");

const toc = (entries) => {
  const cached = entries.map(({ title: entryTitle, level, page }) => {
    const indent = Math.max(0, level - 1) * 360;
    return `<w:p><w:pPr><w:pStyle w:val="TOC${level}"/><w:tabs><w:tab w:val="right" w:leader="dot" w:pos="9000"/></w:tabs><w:ind w:left="${indent}"/></w:pPr><w:r><w:t>${xmlEscape(entryTitle)}</w:t></w:r><w:r><w:tab/></w:r><w:r><w:t>${xmlEscape(page)}</w:t></w:r></w:p>`;
  }).join("");
  return ImportedXmlComponent.fromXmlString(`<w:sdt xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main"><w:sdtPr><w:alias w:val="Indice"/></w:sdtPr><w:sdtContent><w:p><w:r><w:fldChar w:fldCharType="begin" w:dirty="true"/><w:instrText xml:space="preserve"> TOC \\o &quot;1-3&quot; \\h \\z \\u </w:instrText><w:fldChar w:fldCharType="separate"/></w:r></w:p>${cached}<w:p><w:r><w:fldChar w:fldCharType="end"/></w:r></w:p></w:sdtContent></w:sdt>`).root[0];
};

const makeTable = (headers, rows, colWidths) => {
  const widths = colWidths || headers.map(() => 2400);
  const headerCell = (text, idx) => cell(text, {
    shading: { type: ShadingType.CLEAR, fill: palette.fill },
    width: { size: widths[idx], type: WidthType.DXA },
  });
  return new Table({
    width: { size: 100, type: WidthType.PERCENTAGE },
    columnWidths: widths,
    rows: [
      new TableRow({ children: headers.map((h, i) => headerCell(h, i)) }),
      ...rows.map(r => new TableRow({ children: r.map((c, i) => cell(c, { width: { size: widths[i], type: WidthType.DXA } })) })),
    ],
  });
};

// ============================================================
// DATI: catalogo modelli iPhone con pagina dedicata
// ============================================================
const PREZZO = "60 €";
const modelli = [
  // [modello, slug, prezzo vetrino (UNICO 60€), note]
  ["iPhone 8", "iphone-8", PREZZO, "Vetrino singolo, intervento rapido"],
  ["iPhone 8 Plus", "iphone-8-plus", PREZZO, "Doppio vetrino"],
  ["iPhone X", "iphone-x", PREZZO, "Doppio vetrino verticale"],
  ["iPhone XR", "iphone-xr", PREZZO, "Vetrino singolo"],
  ["iPhone XS", "iphone-xs", PREZZO, "Doppio vetrino"],
  ["iPhone XS Max", "iphone-xs-max", PREZZO, "Doppio vetrino"],
  ["iPhone 11", "iphone-11", PREZZO, "Modulo squadrato doppio"],
  ["iPhone 11 Pro", "iphone-11-pro", PREZZO, "Triplo vetrino"],
  ["iPhone 11 Pro Max", "iphone-11-pro-max", PREZZO, "Triplo vetrino"],
  ["iPhone 12 mini", "iphone-12-mini", PREZZO, "Doppio vetrino diagonale"],
  ["iPhone 12", "iphone-12", PREZZO, "Doppio vetrino diagonale"],
  ["iPhone 12 Pro", "iphone-12-pro", PREZZO, "Triplo vetrino + LiDAR"],
  ["iPhone 12 Pro Max", "iphone-12-pro-max", PREZZO, "Triplo vetrino + LiDAR"],
  ["iPhone 13 mini", "iphone-13-mini", PREZZO, "Doppio vetrino diagonale"],
  ["iPhone 13", "iphone-13", PREZZO, "Modello più diffuso a Torino"],
  ["iPhone 13 Pro", "iphone-13-pro", PREZZO, "Triplo vetrino grandi dimensioni"],
  ["iPhone 13 Pro Max", "iphone-13-pro-max", PREZZO, "Triplo vetrino grandi dimensioni"],
  ["iPhone 14", "iphone-14", PREZZO, "Doppio vetrino"],
  ["iPhone 14 Plus", "iphone-14-plus", PREZZO, "Doppio vetrino"],
  ["iPhone 14 Pro", "iphone-14-pro", PREZZO, "Triplo vetrino 48 MP"],
  ["iPhone 14 Pro Max", "iphone-14-pro-max", PREZZO, "Triplo vetrino 48 MP"],
  ["iPhone 15", "iphone-15", PREZZO, "Doppio vetrino"],
  ["iPhone 15 Plus", "iphone-15-plus", PREZZO, "Doppio vetrino"],
  ["iPhone 15 Pro", "iphone-15-pro", PREZZO, "Titanio, triplo vetrino"],
  ["iPhone 15 Pro Max", "iphone-15-pro-max", PREZZO, "Titanio, triplo vetrino"],
  ["iPhone 16e", "iphone-16e", PREZZO, "Vetrino singolo"],
  ["iPhone 16", "iphone-16", PREZZO, "Doppio vetrino verticale"],
  ["iPhone 16 Plus", "iphone-16-plus", PREZZO, "Doppio vetrino verticale"],
  ["iPhone 16 Pro", "iphone-16-pro", PREZZO, "Triplo vetrino"],
  ["iPhone 16 Pro Max", "iphone-16-pro-max", PREZZO, "Triplo vetrino"],
  ["iPhone 17", "iphone-17", PREZZO, "Novità 2025"],
  ["iPhone Air", "iphone-air", PREZZO, "Design sottile, vetrino singolo"],
  ["iPhone 17 Pro", "iphone-17-pro", PREZZO, "Nuovo modulo fotocamera"],
  ["iPhone 17 Pro Max", "iphone-17-pro-max", PREZZO, "Nuovo modulo fotocamera"],
];

const tocEntries = [
  { title: T`1. Obiettivo e Opportunità del Servizio`, level: 1, page: 2 },
  { title: T`2. Come Cerca il Cliente: i 4 Intenti`, level: 1, page: 3 },
  { title: T`3. Keyword Map: Costo, Dove, Sintomi, Modelli`, level: 1, page: 4 },
  { title: T`4. Architettura Programmatica del Sito`, level: 1, page: 6 },
  { title: T`5. Tabella Pagine per Modello (34 URL)`, level: 1, page: 7 },
  { title: T`6. Template della Pagina Modello`, level: 1, page: 10 },
  { title: T`7. Contenuti Blog: Sintomo → Soluzione`, level: 1, page: 11 },
  { title: T`8. Contenuti DIY: Intercettare chi vuole Fare da Solo (e Convertirlo)`, level: 1, page: 12 },
  { title: T`9. FAQ e Schema Markup`, level: 1, page: 13 },
  { title: T`10. Piano Editoriale 90 Giorni`, level: 1, page: 14 },
  { title: T`11. KPI e Misurazione`, level: 1, page: 15 },
];

const children = [];

// ============================================================
// COVER
// ============================================================
children.push(para(run(title, { bold: true, size: 40, color: palette.dark }), {
  alignment: AlignmentType.CENTER, spacing: { after: 200 },
}));
children.push(para(run(subtitle, { size: 26, color: palette.primary }), {
  alignment: AlignmentType.CENTER, spacing: { after: 400 },
}));
children.push(para(run(T`Sito: riparazioneschermoiphone.torino.it`, { size: 22 }), { alignment: AlignmentType.CENTER }));
children.push(para(run(T`Attività: Riparazione iPhone Torino — Corso Allamano 17`, { size: 22 }), { alignment: AlignmentType.CENTER }));
children.push(para(run(T`Focus: Sostituzione vetrino fotocamera iPhone — PREZZO UNICO 60€ tutti i modelli — Obiettivo: prenotazioni e arrivi in laboratorio`, { size: 22 }), { alignment: AlignmentType.CENTER }));
children.push(para(run(T`Data: 22 Agosto 2026`, { size: 22, italics: true }), { alignment: AlignmentType.CENTER, spacing: { after: 400 } }));

children.push(h1(T`Indice`));
children.push(note(T`Aggiornare l'indice in Word: selezionare e premere F9`));
children.push(toc(tocEntries));

// ============================================================
// 1. OBIETTIVO
// ============================================================
children.push(h1(T`1. Obiettivo e Opportunità del Servizio`));

children.push(p(T`L'obiettivo è fare della sostituzione del vetrino della fotocamera un servizio ad alto volume come il cambio schermo e il cambio batteria. È un danno molto frequente (il modulo fotocamera sporge e si rompe con le cadute), ma quasi nessun riparatore a Torino ha pagine dedicate per modello: la concorrenza SEO è bassa e l'intento di acquisto è altissimo.`));

children.push(h2(T`1.1 Perché questo servizio può diventare un grande volume`));
children.push(bullet(T`Danno frequentissimo: il vetro delle fotocamere sporge dal corpo del telefono ed è il primo punto di impatto nelle cadute, anche con la cover.`));
children.push(bullet(T`Bassa concorrenza locale: la maggior parte dei competitor indicizza solo "riparazione iPhone" e "cambio schermo". Pochissimi hanno pagine "vetrino fotocamera iPhone [modello]".`));
children.push(bullet(T`Alto intento transazionale: chi cerca "quanto costa riparare vetrino fotocamera iPhone" ha già il danno e vuole un preventivo subito.`));
children.push(bullet(T`Buon margine: il ricambio (solo vetrino) costa pochi euro; il prezzo è giustificato da manodopera, rapidità e garanzia.`));
children.push(bullet(T`Effetto rete: 34 pagine modello si rinforzano a vicenda via link interni e alzano l'autorevolezza dell'intero cluster fotocamera.`));
children.push(bullet(T`PREZZO UNICO 60€ per tutti i modelli: un messaggio semplicissimo da comunicare e da ricordare ("qualsiasi iPhone, vetrino fotocamera, 60€"). Elimina l'incertezza del preventivo, che è il principale freno alla conversione, e rende ogni pagina modello immediatamente convincente.`));
children.push(bullet(T`Obiettivo di ogni contenuto (pagine, blog, DIY): portare il cliente in laboratorio a Corso Allamano 17 o a prenotare l'intervento. Il traffico organico è il mezzo, la prenotazione è il KPI.`));

children.push(h2(T`1.2 Distinzione critica da comunicare nelle pagine`));
children.push(p(T`Ogni pagina deve spiegare la differenza tra tre livelli di danno, perché il cliente non li distingue e il prezzo cambia molto:`));
children.push(bullet(T`Solo vetrino rotto (vetro protettivo esterno): sostituzione rapida, PREZZO UNICO 60€ per qualsiasi modello iPhone, tutto incluso. È il caso più frequente.`));
children.push(bullet(T`Vetrino rotto + fotocamera danneggiata: se l'obiettivo interno ha preso il colpo servono 60-90 minuti e un ricambio fotocamera; prezzo superiore, comunicato dopo diagnosi gratuita.`));
children.push(bullet(T`Danno al modulo completo: casi rari con danni alla struttura; preventivo dopo diagnosi gratuita.`));
children.push(tip(T`La pagina deve vendere il caso 1 (prezzo unico 60€ ben visibile) e usare i casi 2-3 per giustificare la diagnosi gratuita in laboratorio — che è anche il gancio per far venire il cliente di persona.`));

// ============================================================
// 2. INTENTI
// ============================================================
children.push(h1(T`2. Come Cerca il Cliente: i 4 Intenti`));

children.push(p(T`Il percorso di ricerca del cliente con il vetrino rotto segue 4 intenti distinti. Ognuno richiede un tipo di pagina diverso:`));

children.push(makeTable(
  ["Intento", "Esempi di ricerca", "Tipo di pagina", "Fase funnel"],
  [
    ["SINTOMO (non sa cosa si è rotto)", "foto sfocate iPhone, alone nelle foto iPhone, macchia nera foto iPhone", "Articolo blog sintomo → soluzione", "Consapevolezza"],
    ["COSTO (vuole il prezzo)", "quanto costa riparare vetrino fotocamera iPhone, prezzo cambio vetro camera iPhone 13", "Pagina modello + hub prezzi", "Valutazione"],
    ["DOVE (cerca il negozio)", "riparazione vetrino fotocamera iPhone Torino, cambio vetro camera iPhone vicino a me", "Pagina locale Torino + scheda Google", "Decisione"],
    ["DIY (vuole fare da solo)", "cambiare vetrino fotocamera iPhone fai da te, kit vetrino fotocamera iPhone", "Guida DIY onesta → converte a prenotazione (sezione 8)", "Valutazione"],
  ],
  [2200, 3200, 2200, 1600]
));

children.push(warn(T`Non mischiare gli intenti sulla stessa URL: le pagine modello rispondono a COSTO+DOVE, i blog a SINTOMO+DIY. Mischiarli diluisce il ranking di entrambi.`));

// ============================================================
// 3. KEYWORD MAP
// ============================================================
children.push(h1(T`3. Keyword Map: Costo, Dove, Sintomi, Modelli`));

children.push(note(T`I volumi sotto sono stime indicative basate su pattern di ricerca tipici del mercato italiano, NON dati verificati: validarli con Google Keyword Planner e con le impression reali di Search Console dopo la pubblicazione.`));

children.push(h2(T`3.1 Keyword principali (hub + pagina locale)`));
children.push(makeTable(
  ["Keyword", "Vol. stimato/mese (IT)", "Difficoltà", "Target URL"],
  [
    ["riparazione vetrino fotocamera iPhone", "300 - 500", "Bassa", "Hub /vetrino-fotocamera-iphone/"],
    ["quanto costa riparare vetrino fotocamera iPhone", "150 - 300", "Bassa", "Hub (sezione prezzi)"],
    ["cambio vetro fotocamera iPhone", "150 - 250", "Bassa", "Hub"],
    ["vetro fotocamera iPhone rotto", "200 - 400", "Bassa", "Hub + blog sintomo"],
    ["riparazione vetrino fotocamera iPhone Torino", "20 - 50", "Molto bassa", "Hub (anchor Torino)"],
    ["sostituzione vetrino camera iPhone prezzo", "50 - 100", "Bassa", "Hub (tabella prezzi)"],
  ],
  [3000, 2000, 1500, 3000]
));

children.push(h2(T`3.2 Keyword per modello (pattern long-tail)`));
children.push(p(T`Il pattern si ripete identico per ogni modello. Esempi sui modelli a maggiore diffusione:`));
children.push(makeTable(
  ["Pattern keyword", "Esempio iPhone 13", "Vol. stimato/mese", "Target"],
  [
    ["vetrino fotocamera iPhone {modello}", "vetrino fotocamera iPhone 13", "50 - 90", "Pagina modello"],
    ["vetro camera iPhone {modello} rotto", "vetro camera iPhone 13 rotto", "30 - 70", "Pagina modello"],
    ["quanto costa cambiare vetrino fotocamera iPhone {modello}", "quanto costa cambiare vetrino fotocamera iPhone 13", "10 - 40", "Pagina modello"],
    ["riparazione fotocamera iPhone {modello} Torino", "riparazione fotocamera iPhone 13 Torino", "0 - 10", "Pagina modello"],
    ["vetro fotocamera iPhone {modello} prezzo", "vetro fotocamera iPhone 13 prezzo", "10 - 30", "Pagina modello"],
  ],
  [3200, 3200, 1800, 2000]
));

children.push(h2(T`3.3 Keyword sintomo (blog)`));
children.push(makeTable(
  ["Keyword sintomo", "Vol. stimato/mese (IT)", "Articolo"],
  [
    ["foto sfocate iPhone cosa fare", "300 - 600", "Blog: cause e soluzioni"],
    ["alone nelle foto iPhone", "100 - 200", "Blog: vetrino sporco o rotto"],
    ["macchia nera nelle foto iPhone", "100 - 200", "Blog: polvere sotto il vetrino"],
    ["foto con riflessi di notte iPhone", "50 - 100", "Blog: micro-graffi sul vetrino"],
    ["fotocamera iPhone non mette a fuoco", "200 - 400", "Blog: vetrino vs obiettivo"],
    ["si può sostituire solo il vetro della fotocamera iPhone", "50 - 100", "Blog: sì, ecco come e quanto costa"],
  ],
  [3800, 2000, 3200]
));

children.push(tip(T`Le keyword sintomo hanno volumi più alti delle keyword transazionali: il blog è la porta d'ingresso del funnel, le pagine modello chiudono la vendita.`));

// ============================================================
// 4. ARCHITETTURA
// ============================================================
children.push(h1(T`4. Architettura Programmatica del Sito`));

children.push(p(T`Struttura a silos: una pagina hub che risponde a "quanto costa" e "dove", e 34 pagine modello generate dallo stesso template. In Laravel basta una tabella modelli e una rotta dinamica.`));

children.push(h2(T`4.1 Struttura URL`));
children.push(bullet(T`Hub: /vetrino-fotocamera-iphone/ — prezzi completi, tabella tutti i modelli, FAQ, link a tutte le pagine modello.`));
children.push(bullet(T`Pagine modello: /vetrino-fotocamera-iphone/{slug}/ — es. /vetrino-fotocamera-iphone/iphone-13/`));
children.push(bullet(T`Blog sintomi: /blog/foto-sfocate-iphone-vetrino-rotto/, /blog/macchia-nera-foto-iphone/, ecc.`));

children.push(h2(T`4.2 Implementazione Laravel (pattern già usato nel progetto)`));
children.push(bullet(T`Tabella "camera_lens_models": slug, nome modello, prezzo vetrino, prezzo vetrino+fotocamera, tempi, note ricambio.`));
children.push(bullet(T`Una sola view Blade per la pagina modello, popolata dal record: title, H1, meta description, tabella prezzi, FAQ generate per modello.`));
children.push(bullet(T`Rotta: Route::get('/vetrino-fotocamera-iphone/{slug}', ...) con controllo 404 per slug non validi.`));
children.push(bullet(T`Breadcrumb + schema BreadcrumbList automatici dal slug.`));

children.push(h2(T`4.3 Link interni e conversione a prenotazione`));
children.push(bullet(T`Hub → tutte le 34 pagine modello (tabella prezzi con link).`));
children.push(bullet(T`Ogni pagina modello → hub ("vedi tutti i modelli"), → pagina modello precedente/successivo, → 2-3 articoli blog sintomo/DIY.`));
children.push(bullet(T`Ogni articolo blog e DIY → hub e → pagine modello citate nel testo, con CTA "Prenota la riparazione a 60€".`));
children.push(bullet(T`Menu/footer: voce "Vetrino Fotocamera 60€" nel menu servizi, allo stesso livello di Cambio Schermo e Cambio Batteria.`));
children.push(bullet(T`Pulsante prenotazione (modulo o WhatsApp con messaggio precompilato per modello) sticky su mobile: il 90% di queste ricerche arriva da telefono.`));

// ============================================================
// 5. TABELLA PAGINE PER MODELLO
// ============================================================
children.push(h1(T`5. Tabella Pagine per Modello (34 URL)`));

children.push(tip(T`PREZZO UNICO: il cambio vetrino costa 60€ per tutti i modelli, ricambio e manodopera inclusi. La tabella sotto riporta quindi lo stesso prezzo su ogni riga: questa semplicità è la leva di conversione principale e va ripetuta in title, meta description, H2 prezzo e FAQ di ogni pagina.`));

children.push(makeTable(
  ["Modello", "URL slug", "Prezzo vetrino (bozza)", "Note"],
  modelli.map(m => [m[0], "/vetrino-fotocamera-iphone/" + m[1] + "/", m[2], m[3]]),
  [2200, 3400, 2000, 2400]
));

children.push(note(T`Modelli ordinati dal più vecchio al più recente. I volumi di ricerca reali seguono il parco telefoni circolante: a Torino nel 2026 i modelli con più traffico saranno 13, 14, 15 e 16; le pagine dei modelli vecchi costano poco da mantenere e intercettano ricerche a concorrenza zero.`));

// ============================================================
// 6. TEMPLATE PAGINA MODELLO
// ============================================================
children.push(h1(T`6. Template della Pagina Modello`));

children.push(p(T`Ogni pagina modello segue questo schema (esempio iPhone 13). Il contenuto è generato dai campi del database, con blocchi di testo variabili per modello per evitare contenuto duplicato.`));

children.push(h2(T`6.1 Meta e struttura heading`));
children.push(makeTable(
  ["Elemento", "Contenuto template"],
  [
    ["Title tag", "Vetrino Fotocamera iPhone 13 Rotto? Riparazione a Torino in 30 Min | 60€"],
    ["Meta description", "Vetro fotocamera iPhone 13 rotto o crepato? Sostituzione vetrino in 30 minuti a Torino, Corso Allamano 17. Prezzo unico: 60€ tutto incluso. Prenota su WhatsApp."],
    ["H1", "Sostituzione Vetrino Fotocamera iPhone 13 a Torino"],
    ["H2 - 1", "Quanto costa cambiare il vetrino della fotocamera di iPhone 13 (risposta: 60€)"],
    ["H2 - 2", "Come capire se è rotto solo il vetrino (o anche la fotocamera)"],
    ["H2 - 3", "Come avviene la riparazione (tempi e garanzia)"],
    ["H2 - 4", "Dove riparare il vetrino fotocamera iPhone 13 a Torino"],
    ["H2 - 5", "Domande frequenti su iPhone 13"],
  ],
  [2200, 7800]
));

children.push(h2(T`6.2 Blocchi di contenuto obbligatori`));
children.push(bullet(T`Tabella prezzo in alto (above the fold): vetrino 60€ prezzo unico, vetrino+fotocamera solo dopo diagnosi, diagnosi gratuita. Il prezzo è la risposta alla ricerca "quanto costa": deve essere visibile senza scroll, con accanto il pulsante Prenota.`));
children.push(bullet(T`Box prenotazione immediata: 3 opzioni — WhatsApp con messaggio precompilato ("Vetrino fotocamera iPhone 13 — 60€"), telefono, modulo con scelta giorno/fascia oraria. Ripetuto 3 volte nella pagina.`));
children.push(bullet(T`Foto reale del modello con vetrino rotto + foto del dopo riparazione (E-E-A-T: prova che il lavoro lo fai davvero).`));
children.push(bullet(T`Box "Dove siamo": Corso Allamano 17, Torino — mappa, orari, telefono, WhatsApp. Risponde all'intento DOVE.`));
children.push(bullet(T`Sezione sintomi con link ai blog ("foto sfocate? ecco come capire la causa").`));
children.push(bullet(T`4-5 FAQ specifiche del modello con schema FAQPage.`));
children.push(bullet(T`CTA ripetuta 3 volte: chiama, WhatsApp, modulo preventivo.`));

children.push(h2(T`6.3 Testi variabili per modello (anti-duplicazione)`));
children.push(p(T`Per evitare il filtro contenuti duplicati, ogni pagina deve avere almeno 3 blocchi di testo unici generati dalle specifiche del modello:`));
children.push(bullet(T`Descrizione del modulo fotocamera specifico (numero lenti, disposizione, dimensioni vetrini).`));
children.push(bullet(T`Note di riparazione specifiche (es. "su iPhone 14 Pro i tre vetrini sono molto sporgenti e si rompono più spesso", "su iPhone 16e il vetrino è singolo e l'intervento è più rapido").`));
children.push(bullet(T`FAQ con il nome del modello dentro domanda e risposta.`));

// ============================================================
// 7. BLOG SINTOMO
// ============================================================
children.push(h1(T`7. Contenuti Blog: Sintomo → Soluzione`));

children.push(p(T`Stessa logica del funnel batteria: il cliente cerca prima il sintomo, poi la soluzione. Ogni articolo blog diagnostica il sintomo e rimanda alla pagina modello o all'hub prezzi.`));

children.push(makeTable(
  ["#", "Titolo articolo", "Keyword target", "CTA finale"],
  [
    ["1", "Foto sfocate con iPhone? Le 5 cause (e quando è il vetrino rotto)", "foto sfocate iPhone", "Hub prezzi vetrino"],
    ["2", "Alone o alone luminoso nelle foto iPhone: vetrino sporco, graffiato o rotto", "alone nelle foto iPhone", "Hub + pulizia gratuita in negozio"],
    ["3", "Macchia nera nelle foto iPhone: polvere sotto il vetrino della fotocamera", "macchia nera foto iPhone", "Pagine modello"],
    ["4", "Vetrino fotocamera iPhone rotto: si può cambiare solo il vetro?", "si può cambiare solo il vetro fotocamera iPhone", "Hub (risposta: sì, prezzo unico 60€)"],
    ["5", "Vetro fotocamera iPhone crepato: rischi se non lo ripari subito", "vetro fotocamera iPhone crepato", "Hub (polvere/umidità → danno fotocamera)"],
    ["6", "Fotocamera iPhone non mette a fuoco: vetrino o obiettivo?", "fotocamera iPhone non mette a fuoco", "Diagnosi gratuita"],
    ["7", "Quanto costa riparare il vetrino della fotocamera di un iPhone nel 2026", "quanto costa riparare vetrino fotocamera iPhone", "Tabella prezzi: 60€ tutti i modelli"],
    ["8", "Cover con protezione fotocamera: servono davvero? (e cosa fare se è troppo tardi)", "protezione fotocamera iPhone", "Pagine modello"],
  ],
  [600, 4200, 2600, 2400]
));

children.push(tip(T`L'articolo 7 è il ponte perfetto: intercetta la keyword "quanto costa" in forma informativa e porta direttamente alla tabella prezzi dell'hub.`));

// ============================================================
// 8. DIY → LABORATORIO
// ============================================================
children.push(h1(T`8. Contenuti DIY: Intercettare chi vuole Fare da Solo (e Convertirlo)`));

children.push(p(T`Una fetta importante di chi rompe il vetrino cerca prima "come cambiarlo da solo". Non dobbiamo ignorarla: è traffico ad alto volume e bassa concorrenza. La strategia è pubblicare guide DIY oneste e dettagliate, che mostrano davvero come si fa — e nel farlo dimostrano perché conviene portarlo in laboratorio a 60€.`));

children.push(h2(T`8.1 Logica di conversione DIY → prenotazione`));
children.push(bullet(T`La guida spiega davvero il procedimento (E-E-A-T: dimostriamo competenza reale), ma con onestà mostra i punti critici: scollare i frammenti di vetro senza graffiare l'obiettivo, la polvere che entra nel modulo, la colla specifica, gli attrezzi necessari.`));
children.push(bullet(T`Il conto economico fa il resto: kit vetrino + attrezzi + colla costano 20-35€, il rischio di danneggiare la fotocamera (riparazione da 100€+) è reale, il tempo è 1-2 ore. A fronte di 60€ fatti in 30 minuti con garanzia 12 mesi, la prenotazione diventa la scelta razionale.`));
children.push(bullet(T`CTA specifica a metà e a fine articolo: "Non te la senti? Lo facciamo noi a 60€, in 30 minuti, a Torino — prenota su WhatsApp".`));
children.push(warn(T`Mai sabotare la guida (passi mancanti, info false): Google premia le guide complete e il lettore se ne accorge. La conversione viene dal conto economico e dal rischio, non dal nascondere informazioni.`));

children.push(h2(T`8.2 Articoli DIY da pubblicare`));
children.push(makeTable(
  ["#", "Titolo articolo DIY", "Keyword target", "Gancio di conversione"],
  [
    ["D1", "Come cambiare il vetrino della fotocamera dell'iPhone da solo: guida completa", "cambiare vetrino fotocamera iPhone fai da te", "Conto kit 20-35€ + rischi vs 60€ in laboratorio"],
    ["D2", "Kit vetrino fotocamera iPhone su Amazon: funzionano? Pro e contro", "kit vetrino fotocamera iPhone", "Qualità vetrini generici vs ricambio di qualità"],
    ["D3", "Come togliere i pezzi di vetro rotto dalla fotocamera iPhone senza danni", "rimuovere vetro rotto fotocamera iPhone", "Il punto dove si graffia l'obiettivo → diagnosi gratuita"],
    ["D4", "Vetrino fotocamera iPhone: colla, adesivo o pressione? Cosa serve davvero", "colla vetrino fotocamera iPhone", "Attrezzatura professionale che non hai a casa"],
    ["D5", "Ho provato a cambiare il vetrino da solo: errori che vediamo ogni settimana in laboratorio", "vetrino fotocamera iPhone rotto fai da te", "Foto reali dei fai-da-te finiti male → prenota"],
  ],
  [600, 4000, 2800, 3000]
));

children.push(h2(T`8.3 Tracciamento della conversione`));
children.push(bullet(T`Link CTA con parametro UTM dedicato (es. ?utm_source=diy) per misurare quante prenotazioni arrivano dagli articoli DIY.`));
children.push(bullet(T`Messaggio WhatsApp precompilato diverso per il cluster DIY ("Ho letto la guida, preferisco farlo fare a voi") per riconoscere il canale anche nelle conversazioni.`));

// ============================================================
// 9. FAQ E SCHEMA
// ============================================================
children.push(h1(T`9. FAQ e Schema Markup`));

children.push(h2(T`9.1 FAQ per l'hub (schema FAQPage)`));
children.push(bullet(T`Quanto costa cambiare il vetrino della fotocamera di un iPhone? → 60€ per tutti i modelli, tutto incluso (ricambio, manodopera, garanzia 12 mesi).`));
children.push(bullet(T`Si può sostituire solo il vetrino senza cambiare la fotocamera? → Sì, nella maggior parte dei casi. Se la caduta non ha danneggiato l'obiettivo interno si sostituisce solo il vetro protettivo.`));
children.push(bullet(T`Quanto dura la riparazione? → 30-60 minuti in negozio, senza appuntamento.`));
children.push(bullet(T`Perdo i dati o le foto? → No, l'intervento non tocca la memoria del telefono.`));
children.push(bullet(T`Il Face ID e le altre funzioni restano intatti? → Sì, il vetrino fotocamera posteriore non è collegato al Face ID.`));
children.push(bullet(T`La riparazione è coperta da garanzia? → 12 mesi su ricambio e manodopera.`));

children.push(h2(T`9.2 Schema markup da implementare`));
children.push(bullet(T`LocalBusiness (già presente sul sito): mantenere aggiornato con il nuovo servizio in "makesOffer".`));
children.push(bullet(T`Service + Offer su ogni pagina modello: name "Sostituzione vetrino fotocamera iPhone {modello}", price, priceCurrency EUR, areaServed Torino.`));
children.push(bullet(T`FAQPage su hub e pagine modello (massimo 5-6 FAQ per pagina).`));
children.push(bullet(T`BreadcrumbList automatica dal slug.`));
children.push(bullet(T`Article sui blog con autore e data (E-E-A-T).`));

// ============================================================
// 9. PIANO EDITORIALE
// ============================================================
children.push(h1(T`10. Piano Editoriale 90 Giorni`));

children.push(makeTable(
  ["Settimana", "Azione", "Output"],
  [
    ["1-2", "Setup tecnico: tabella modelli, rotta Laravel, view template, schema markup, box prenotazione WhatsApp", "Hub online + 3 pagine modello pilota (13, 14, 15)"],
    ["3-4", "Pubblicazione pagine modello ad alto volume: 12, 13 Pro, 14 Pro, 15 Pro, 16, 16 Pro, 17", "8 pagine modello"],
    ["5-6", "Articoli blog sintomo 1-4 + completamento pagine modello (tutte le 34)", "4 blog + 23 pagine modello restanti"],
    ["7-8", "Articoli DIY D1-D3 (guide complete con foto reali) + blog 5-6", "5 articoli conversione DIY"],
    ["9-10", "Articoli DIY D4-D5 + blog 7-8 + aggiornamento scheda Google Business (servizio 60€ + foto)", "Cluster completo + GBP aggiornata"],
    ["11-12", "Analisi Search Console: query reali, ottimizzazione title/meta, primo conteggio prenotazioni per canale", "Primo ciclo di ottimizzazione"],
  ],
  [1400, 5600, 3000]
));

// ============================================================
// 11. KPI
// ============================================================
children.push(h1(T`11. KPI e Misurazione`));

children.push(h2(T`11.1 Cosa misurare (Search Console + analytics)`));
children.push(bullet(T`Impression e posizione media per le query "vetrino fotocamera" + "vetro camera" (filtro regex in Search Console).`));
children.push(bullet(T`CTR per pagina modello: sotto il 2% → riscrivere title/meta con il prezzo unico 60€ più evidente.`));
children.push(bullet(T`PRENOTAZIONI per pagina: click WhatsApp, chiamate, invii modulo con scelta fascia oraria (obiettivo: 5-8% dalle pagine modello). È il KPI principale, prima ancora del traffico.`));
children.push(bullet(T`Arrivi in laboratorio dal cluster: chiedere sempre "come ci hai trovato?" e registrare — la prenotazione online non cattura chi viene direttamente.`));
children.push(bullet(T`Rapporto traffico blog/DIY → hub: quanti lettori sintomo e fai-da-te arrivano alla tabella prezzi e prenotano.`));

children.push(h2(T`11.2 Obiettivi realistici a 6 mesi`));
children.push(makeTable(
  ["Metrica", "Obiettivo 6 mesi"],
  [
    ["Pagine indicizzate (hub + 34 modelli + 8 blog + 5 DIY)", "48/48"],
    ["Impression/mese cluster vetrino fotocamera", "8.000 - 15.000"],
    ["Click organici/mese", "400 - 800"],
    ["Prenotazioni/mese dal cluster (WhatsApp + modulo + chiamate)", "20 - 40"],
    ["Riparazioni vetrino/mese a 60€ (volume servizio)", "10 - 20"],
  ],
  [5000, 5000]
));

children.push(note(T`Obiettivi stimati, da ricalibrare dopo i primi 60 giorni di dati reali Search Console. Il punto di svolta è quando "vetrino fotocamera" diventa stabilmente una delle top 5 query del sito, come successo per schermo e batteria.`));

children.push(h2(T`11.3 Rischi da evitare`));
children.push(warn(T`Contenuto duplicato tra pagine modello: senza i blocchi variabili (sezione 6.3) Google indicizza solo alcune pagine.`));
children.push(warn(T`Il prezzo unico 60€ deve essere reale e onorato sempre: se in laboratorio il prezzo cambia, conversioni e recensioni crollano.`));
children.push(warn(T`Thin content sui modelli vecchi: per i modelli poco cercati va bene una pagina più corta, ma mai vuota o identica alle altre.`));

// ============================================================
// DOCUMENT
// ============================================================
const doc = new Document({
  features: { updateFields: true },
  sections: [{
    headers: { default: new Header({ children: [para(run(T`Vetrino Fotocamera iPhone — Strategia SEO — Riparazione iPhone Torino`, { size: 18, color: palette.light }), { alignment: AlignmentType.CENTER })] }) },
    footers: { default: new Footer({ children: [para(
      new TextRun({ children: [PageNumber.CURRENT], font, size: 18 }),
      { alignment: AlignmentType.CENTER },
    )] }) },
    children,
  }],
});

fs.writeFileSync(outputPath, await Packer.toBuffer(doc));
console.log("Written:", outputPath);
