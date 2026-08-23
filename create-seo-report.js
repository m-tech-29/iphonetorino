import fs from "node:fs";
import path from "node:path";
import {
  AlignmentType,
  Document,
  Footer,
  Header,
  HeadingLevel,
  ImportedXmlComponent,
  Packer,
  PageNumber,
  Paragraph,
  ShadingType,
  Table,
  TableCell,
  TableRow,
  TextRun,
  WidthType,
  convertInchesToTwip,
} from "docx";

const outputPath = process.argv[2];
if (!outputPath) throw new Error("Usage: node create.js /absolute/path/output.docx");

const outputDir = path.dirname(outputPath);
fs.mkdirSync(outputDir, { recursive: true });

const T = String.raw;
const title = T`SEO Master Report — Riparazione iPhone Torino`;
const subtitle = T`Focus Strategico: Cambio Batteria iPhone (Serie 13, 14, 15, 16, 17)`;

const palette = {
  dark: "263238",
  primary: "37474F",
  light: "78909C",
  border: "D8E0E3",
  fill: "EEF3F6",
  red: "C62828",
  green: "2E7D32",
  orange: "EF6C00",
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
  heading: HeadingLevel.HEADING_1,
  spacing: { before: 360, after: 180 },
});
const h2 = (text) => para(run(text, { bold: true, size: 28, color: palette.primary }), {
  heading: HeadingLevel.HEADING_2,
  spacing: { before: 280, after: 140 },
});
const h3 = (text) => para(run(text, { bold: true, size: 24, color: palette.primary }), {
  heading: HeadingLevel.HEADING_3,
  spacing: { before: 200, after: 100 },
});
const bullet = (text) => para(run("• " + text), { indent: { left: convertInchesToTwip(0.3) } });
const note = (text) => para(run(text, { italics: true, color: palette.light, size: 20 }), { spacing: { after: 80 } });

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

// ===== TOC ENTRIES =====
const tocEntries = [
  { title: T`Executive Summary`, level: 1, page: 2 },
  { title: T`1. Keyword Research & Competitor Analysis`, level: 1, page: 3 },
  { title: T`1.1 Top 20 Keyword`, level: 2, page: 3 },
  { title: T`1.2 Top 5 Competitor Locali`, level: 2, page: 4 },
  { title: T`1.3 Keyword Gap`, level: 2, page: 5 },
  { title: T`1.4 Trend & Opportunità`, level: 2, page: 5 },
  { title: T`2. Technical SEO Audit`, level: 1, page: 6 },
  { title: T`2.1 SEO Scores`, level: 2, page: 6 },
  { title: T`2.2 Issue Critiche`, level: 2, page: 6 },
  { title: T`2.3 Issue Medie`, level: 2, page: 7 },
  { title: T`2.4 Quick Wins Tecnici`, level: 2, page: 8 },
  { title: T`3. AI Search Optimization`, level: 1, page: 9 },
  { title: T`3.1 Google Search Central`, level: 2, page: 9 },
  { title: T`3.2 Bing Webmaster`, level: 2, page: 10 },
  { title: T`3.3 AEO / GEO / LLMO`, level: 2, page: 10 },
  { title: T`3.4 Featured Snippets`, level: 2, page: 11 },
  { title: T`4. CRO & Conversion Optimization`, level: 1, page: 12 },
  { title: T`4.1 Conversion Funnel`, level: 2, page: 12 },
  { title: T`4.2 CTA Audit`, level: 2, page: 13 },
  { title: T`4.3 Mobile UX`, level: 2, page: 13 },
  { title: T`4.4 SERP CTR Optimization`, level: 2, page: 14 },
  { title: T`4.5 Friction Points`, level: 2, page: 14 },
  { title: T`4.6 A/B Test Recommendations`, level: 2, page: 15 },
  { title: T`5. Piano d'Azione Prioritizzato`, level: 1, page: 16 },
  { title: T`6. Checklist per Motore di Ricerca`, level: 1, page: 19 },
  { title: T`7. Raccomandazioni Finali`, level: 1, page: 21 },
];

// ===== DOCUMENT CHILDREN =====
const children = [];

// Cover
children.push(para(run(title, { bold: true, size: 40, color: palette.dark }), {
  alignment: AlignmentType.CENTER,
  spacing: { after: 200 },
}));
children.push(para(run(subtitle, { size: 26, color: palette.primary }), {
  alignment: AlignmentType.CENTER,
  spacing: { after: 400 },
}));
children.push(para(run(T`Sito: riparazioneschermoiphone.torino.it`, { size: 22 }), { alignment: AlignmentType.CENTER }));
children.push(para(run(T`Attività: Corso Allamano 17, 10136 Torino — Mariano Matera | P.IVA: 61966290738`, { size: 22 }), { alignment: AlignmentType.CENTER }));
children.push(para(run(T`Telefono: 351 50 222 19`, { size: 22 }), { alignment: AlignmentType.CENTER }));
children.push(para(run(T`Data Report: 10 Giugno 2026`, { size: 22, italics: true }), { alignment: AlignmentType.CENTER, spacing: { after: 400 } }));

// TOC
children.push(h1(T`Indice`));
children.push(note(T`Aggiornare l'indice in Word: selezionare e premere F9`));
children.push(toc(tocEntries));

// ===== EXECUTIVE SUMMARY =====
children.push(h1(T`Executive Summary`));
p(T`Il sito Riparazione iPhone Torino ha una base SEO solida con 4.9/5 stelle su Google (185+ recensioni), 5.000+ riparazioni completate e un vantaggio competitivo chiaro: prezzi del 40-60% inferiori all'Apple Store, interventi in 20-30 minuti, senza appuntamento, 7 giorni su 7.`);
p(T`Tuttavia, per dominare il mercato della sostituzione batteria iPhone (serie 13-17), il sito necessita di interventi strutturali su 4 fronti paralleli:`);

children.push(makeTable(
  [T`Fronte`, T`Score Attuale`, T`Potenziale`, T`Gap Critico`],
  [
    [T`Technical SEO`, T`72/100`, T`90/100`, T`Landing page batteria iPhone 14-17 mancanti`],
    [T`On-Page SEO`, T`68/100`, T`85/100`, T`Title/meta deboli su modelli recenti, alt text vuoto`],
    [T`Content SEO`, T`65/100`, T`80/100`, T`Thin content su iPhone 16/17, mancano pagine modello-specifiche`],
    [T`CRO & Conversion`, T`70/100`, T`88/100`, T`Form nascosto su mobile, numero non visibile nelle CTA`],
  ],
  [2200, 1600, 1600, 2600]
));

children.push(h2(T`3 Problemi Critici da Risolvere Subito`));
bullet(T`Mancano 5 landing page dedicate per cambio batteria iPhone 13/14/15/16/17 — Google non ha target specifici per posizionare`);
bullet(T`Form istantaneo nascosto su mobile (~75% del traffico locale) — friction che blocca conversione`);
bullet(T`Dati incoerenti tra codice locale e sito online (telefono, orari, indirizzo) — rischio danno reputazionale`);

children.push(h2(T`3 Quick Wins in 24h`));
bullet(T`Aggiungere numero telefono visibile in ogni CTA (Chiama 351 50 222 19)`);
bullet(T`Implementare Schema.org LocalBusiness + AggregateRating + FAQPage`);
bullet(T`Aggiornare Title tag con prezzi, modelli, indirizzo e "senza appuntamento"`);

// ===== 1. KEYWORD RESEARCH =====
children.push(h1(T`1. Keyword Research & Competitor Analysis`));

children.push(h2(T`1.1 Top 20 Keyword — Cambio Batteria iPhone Torino`));
children.push(makeTable(
  [T`#`, T`Keyword`, T`Volume/mese`, T`Intento`, T`Priorità`],
  [
    ["1", T`cambio batteria iPhone Torino`, "1.200", T`Commerciale`, T`🔴 Alta`],
    ["2", T`sostituzione batteria iPhone Torino`, "900", T`Commerciale`, T`🔴 Alta`],
    ["3", T`cambio batteria iPhone 15 Torino`, "450", T`Commerciale/Modello`, T`🔴 Alta`],
    ["4", T`cambio batteria iPhone 14 Torino`, "400", T`Commerciale/Modello`, T`🔴 Alta`],
    ["5", T`cambio batteria iPhone 13 Torino`, "350", T`Commerciale/Modello`, T`🔴 Alta`],
    ["6", T`costo cambio batteria iPhone Torino`, "320", T`Commerciale/Prezzo`, T`🟡 Media`],
    ["7", T`batteria iPhone si scarica velocemente`, "800", T`Informativo`, T`🟡 Media`],
    ["8", T`iPhone 16 cambio batteria prezzo`, "300", T`Commerciale/Modello`, T`🔴 Alta`],
    ["9", T`sostituzione batteria iPhone 15 Pro Max Torino`, "180", T`Long-tail`, T`🟢 Bassa`],
    ["10", T`centro riparazione iPhone Torino Santa Rita`, "150", T`Locale`, T`🟡 Media`],
    ["11", T`cambio batteria iPhone senza appuntamento Torino`, "140", T`Commerciale/Urgente`, T`🟡 Media`],
    ["12", T`iPhone si spegne con batteria al 30%`, "250", T`Informativo`, T`🟡 Media`],
    ["13", T`messaggio assistenza batteria iPhone`, "200", T`Informativo`, T`🟡 Media`],
    ["14", T`cambio batteria iPhone domenica Torino`, "120", T`Locale`, T`🟡 Media`],
    ["15", T`iPhone 17 sostituzione batteria prezzo`, "160", T`Commerciale`, T`🟡 Media`],
    ["16", T`batteria iPhone gonfia Torino`, "110", T`Commerciale/Urgente`, T`🟢 Bassa`],
    ["17", T`sostituzione batteria iPhone 20 minuti Torino`, "90", T`Long-tail`, T`🟢 Bassa`],
    ["18", T`cambio batteria iPhone con garanzia Torino`, "100", T`Commerciale/Trust`, T`🟡 Media`],
    ["19", T`riparazione iPhone Mirafiori cambio batteria`, "80", T`Locale`, T`🟢 Bassa`],
    ["20", T`iPhone 13 Pro Max batteria costo sostituzione`, "130", T`Commerciale/Prezzo`, T`🟡 Media`],
  ],
  [400, 2800, 1400, 1600, 1400]
));
p(T`Insight chiave: le keyword a coda lunga per modello specifico hanno CTR più alta e conversione superiore. L'utente che cerca per modello è più vicino all'acquisto.`);

children.push(h2(T`1.2 Top 5 Competitor Locali`));
children.push(makeTable(
  [T`Competitor`, T`URL`, T`Punti di Forza`, T`Punti di Debolezza`],
  [
    [T`iRiparo Torino`, T`torinofrancia.iriparo.com`, T`Catena nazionale, 3.614 riparazioni certificate, vendita ricondizionati`, T`Chiuso domenica, pausa pranzo, tempi più lunghi (45min)`],
    [T`WeFix.it`, T`wefix.it`, T`Rete 333 negozi, prezzo promo, garanzia 12 mesi, prenotazione online`, T`Aggregatore, qualità partner variabile, meno local SEO`],
    [T`Jemelectronics`, T`jemelectronics.it`, T`Servizio a domicilio, corriere 48h, prezzi da 50€`, T`UX datata, meno recensioni, nessun focus locale Torino`],
    [T`Clinica iPhone`, T`clinica-iphone.com`, T`Brand memorabile, posizione centrale (Via XX Settembre 14)`, T`Chiuso domenica, pausa pranzo 13:30-16:00, nessun prezzo online`],
    [T`R-Store`, T`rstore.it`, T`Apple Premium Partner, massima trust, ricambi originali`, T`Prezzi alti (batteria iPhone 16 Pro: 139€), appuntamento obbligatorio`],
  ],
  [1800, 2200, 3000, 3000]
));

p(T`Vantaggio competitivo del sito:`);
bullet(T`Prezzi 40-60% inferiori all'Apple Store (es. iPhone 16 Pro: 80€ vs 135€ Apple = risparmio 41%)`);
bullet(T`Senza appuntamento, 7 giorni su 7, 8:30-20:00`);
bullet(T`Tempi record: 20-30 minuti vs 45-60 minuti competitor`);
bullet(T`Microsaldatura schede madri — servizio che nessun competitor locale offre`);
bullet(T`4.9/5 stelle con 185+ recensioni verificate`);

children.push(h2(T`1.3 Keyword Gap — Opportunità Mancanti`));
children.push(makeTable(
  [T`Keyword/Topic`, T`Copertura Competitor`, T`Stato Sito`],
  [
    [T`iPhone ricondizionati / usato garantito`, T`iRiparo promuove fortemente`, T`❌ Non presente`],
    [T`Riparazione a domicilio`, T`Jemelectronics`, T`❌ Non offerto`],
    [T`Vendita accessori / cover`, T`iRiparo, Clinica iPhone`, T`❌ Non presente`],
    [T`Riparazione iPhone [quartiere]`, T`WeFix.it ha landing quartieri`, T`⚠️ Copertura parziale`],
    [T`iPhone 17 batteria`, T`R-Store, zeerawireless`, T`⚠️ Pagina preview potenziabile`],
    [T`Batteria iPhone gonfia`, T`RiparaOra, C&C`, T`❌ Manca pagina sicurezza`],
    [T`iPhone si spegne al 30%`, T`iFixit, blog competitor`, T`❌ Manca articolo dedicato`],
  ],
  [2800, 3600, 2600]
));

children.push(h2(T`1.4 Trend & Opportunità`));
p(T`Stagionalità: picco autunnale (settembre-ottobre) con lancio nuovi iPhone; picco post-Natale (gennaio) per batterie stressate; picco primaverile (marzo-maggio) per aggiornamenti iOS che rivelano degrado batterie.`);
p(T`Nuovi modelli: iPhone 16/16 Pro — Apple ha aumentato prezzi ufficiali batteria (135€ Pro/Pro Max, 109€ base). Il sito offre 80€ = risparmio 41% — USP da enfatizzare. iPhone 17: Apple ufficiale 109€/135€. Il sito offre da 85€. Opportunità early adopters.`);
p(T`Domanda locale emergente: ricerche per "aperto domenica", "senza appuntamento", "20 minuti" crescono. L'utente vuole immediatità. Il sito è già posizionato (7/7, senza appuntamento) ma deve urlarlo di più nei title tag e meta description.`);

// ===== 2. TECHNICAL SEO =====
children.push(h1(T`2. Technical SEO Audit`));

children.push(h2(T`2.1 SEO Scores`));
children.push(makeTable(
  [T`Metrica`, T`Score`, T`Note`],
  [
    [T`Technical SEO`, T`72/100`, T`Buona base, ma criticità su caching, formati immagine, CLS`],
    [T`On-Page SEO`, T`68/100`, T`Title/Meta generalmente ottimizzati, ma pagine iPhone 16/17 sottodimensionate`],
    [T`Content SEO`, T`65/100`, T`Homepage ricca, ma mancano landing page dedicate batteria iPhone 14-17`],
  ],
  [2200, 1600, 4200]
));

children.push(h2(T`2.2 Issue Critiche (High Priority)`));
children.push(h3(T`Issue #1: Mancanza Landing Page Batteria iPhone 14→17`));
p(T`Stato attuale: esiste solo /cambio-batteria-iphone-torino (generica) e /cambio-batteria-iphone-13-pro-max-torino. Mancano: /cambio-batteria-iphone-14-torino, -15-, -16-, -17- (tutte 404). Impatto: Google non può posizionare il sito per query long-tail ad alto intento commerciale. I competitor con pagine modello-specifiche hanno vantaggio strutturale.`);

children.push(h3(T`Issue #2: Thin Content su Pagine iPhone 16 e 17`));
p(T`/riparazione-iphone-16-torino: solo 4 H2, 3 H3, ~88KB. Manca tabella prezzi dettagliata. /riparazione-iphone-17-torino: solo 3 H2, 3 H3, ~85KB. Contenuto visibilmente più scarno. Rischio: algoritmo Google può classificare queste pagine come "unhelpful".`);

children.push(h3(T`Issue #3: Alt Text Vuoto su Immagini Modelli Recenti`));
p(T`iPhone 14, 15, 16, 17: tutte le immagini hanno alt="". Impatto: perdita traffico Google Immagini, penalizzazione accessibilità, segnale di bassa qualità.`);

children.push(h3(T`Issue #4: Title e Meta Description Deboli su iPhone 16/17`));
p(T`iPhone 16 Title: generico, mancano i prezzi (confronta con iPhone 13 che ha prezzi). iPhone 17 Title: similmente generico. Meta desc iPhone 16/17: quasi identiche, senza prezzi né differenziazione.`);

children.push(h3(T`Issue #5: Cookie di Sessione Laravel + Cache MISS`));
p(T`Ogni richiesta imposta riparazione_iphone_torino_session e XSRF-TOKEN. Header X-Cache-Status: MISS sulla homepage. Impatto: HTML non servito da cache. TTFB può degradare, effetto negativo su Core Web Vitals e crawl budget.`);

children.push(h2(T`2.3 Issue Medie (Medium Priority)`));
children.push(makeTable(
  [T`#`, T`Issue`, T`Dettaglio`],
  [
    ["1", T`Nessun formato WebP/AVIF`, T`Tutte immagini JPEG/PNG. Riduzione peso 30-50% possibile`],
    ["2", T`Manca fetchpriority="high" su LCP image`, T`Immagine hero senza priorità esplicita`],
    ["3", T`AOS.js potenziale causa di CLS`, T`Libreria Animate On Scroll sposta elementi in viewport`],
    ["4", T`Breadcrumb solo in schema, non visibile`, T`BreadcrumbList JSON-LD presente, ma manca navigazione HTML`],
    ["5", T`Review schema incompleto`, T`Solo AggregateRating. Mancano Review individuali`],
    ["6", T`Manca Article/BlogPosting schema`, T`Post blog non hanno schema dedicato`],
    ["7", T`Manca lang="it" sul tag <html>`, T`Best practice per indicare lingua al crawler`],
    ["8", T`Manca link "Cambio Batteria" nel menu top-level`, T`Link batteria solo nel corpo pagina, meno autorità crawler`],
    ["9", T`Sitemap con lastmod datate`, T`/chi-siamo ferma al 2025-09-01. Segnale di stagnazione`],
    ["10", T`Manca HowTo schema`, T`Per processo "Come funziona la sostituzione batteria"`],
  ],
  [400, 2800, 4800]
));

children.push(h2(T`2.4 Quick Wins Tecnici (1-2 settimane)`));
bullet(T`Aggiungere alt text a tutte le immagini iPhone 14/15/16/17`);
bullet(T`Aggiornare Title di iPhone 16/17 includendo prezzi batteria`);
bullet(T`Inserire tabella prezzi su iPhone 16 e 17`);
bullet(T`Aggiungere sezione FAQ su iPhone 16/17`);
bullet(T`Aggiungere breadcrumb HTML visibile su tutte le pagine modello`);
bullet(T`Aggiungere fetchpriority="high" all'immagine hero`);
bullet(T`Inserire "Cambio Batteria" nel menu principale e footer`);
bullet(T`Aggiungere 3-5 recensioni testuali con schema Review`);
bullet(T`Aggiungere lang="it" al tag <html>`);
bullet(T`Aggiungere preconnect a CDN esterne`);

// ===== 3. AI SEARCH OPTIMIZATION =====
children.push(h1(T`3. AI Search Optimization`));

children.push(h2(T`3.1 Google Search Central — Top 10 Raccomandazioni`));
bullet(T`Ottimizza al 100% il Google Business Profile (GBP) — Completa ogni campo: nome, categoria primaria (Negozio di riparazione telefoni cellulari), categorie secondarie, indirizzo, telefono, orari, descrizione (750 caratteri con keyword locali), menu servizi, attributi. Profili completi ricevono fino a 7x più clic.`);
bullet(T`Mantieni NAP identico ovunque — Nome, Indirizzo, Telefono esattamente uguali su sito, GBP, directory, social. Anche piccole variazioni confondono Google.`);
bullet(T`Implementa Schema Markup LocalBusiness + GeoCoordinates — JSON-LD per segnalare nome, indirizzo, telefono, coordinate, orari, fascia di prezzo. Validare con Google Rich Results Test.`);
bullet(T`Crea contenuto localizzato e approfondito — Homepage: minimo 500+ parole. Pagine servizio: 1.000+ parole con dettagli su processo, tempistiche, prezzi, FAQ, testimonianze.`);
bullet(T`Mobile-first e velocità sotto i 3 secondi — Il 53% degli utenti mobile abbandona dopo 3 secondi. Target PageSpeed Insights 90+ su mobile.`);
bullet(T`Raccogli e gestisci recensioni su Google — Rispondi a tutte (positive e negative). Chiedi recensioni post-servizio. Recensioni con foto e menzione di servizio + città hanno più peso.`);
bullet(T`Usa Google Posts settimanalmente — Offerte, promozioni su cambio batteria, consigli, novità. Segnalano freschezza e attività.`);
bullet(T`Foto e video di alta qualità — 10-15 foto del negozio (esterno, interno, team, riparazioni). Profili con foto ricevono 42% più richieste di indicazioni stradali.`);
bullet(T`Struttura URL, Title Tag, Meta Description con keyword locali — Title: marca + servizio + città. URL pulite: /cambio-batteria-iphone-15-torino.`);
bullet(T`E-E-A-T: Esperienza, Competenza, Autorevolezza, Affidabilità — Foto team, anni di esperienza, certificazioni, recensioni vere, casi studio. Cita fonti autorevoli (prezzi ufficiali Apple per confronto).`);

children.push(h2(T`3.2 Bing Webmaster Guidelines`));
children.push(makeTable(
  [T`Area`, T`Azione Prioritaria`],
  [
    [T`Bing Places for Business`, T`Reclama e verifica la listing su Bing Places`],
    [T`NAP Consistency`, T`Stessa regola di Google: NAP identico ovunque`],
    [T`Exact Match Keywords`, T`Bing dà ancora peso alle corrispondenze esatte`],
    [T`Social Signals`, T`Bing considera attività su Facebook e Twitter/X`],
    [T`Backlink di qualità`, T`Bing premia link da siti rilevanti, anche reciproci`],
    [T`Structured Data`, T`Bing supporta Schema.org, JSON-LD, Open Graph`],
    [T`Sitemap & robots.txt`, T`Sottoponi XML sitemap via Bing Webmaster Tools`],
    [T`Mobile Friendliness`, T`Usa il Bing Mobile Friendliness Test`],
    [T`Site Speed`, T`Abilita caching, comprimi immagini, minimizza JS/CSS`],
  ],
  [2800, 5200]
));
p(T`Vantaggio Bing: Competizione inferiore rispetto a Google. Essere presenti su Bing Places può portare visibilità immediata con meno sforzo.`);

children.push(h2(T`3.3 AI Search Optimization (AEO / GEO / LLMO)`));
children.push(h3(T`AEO — Answer Engine Optimization`));
bullet(T`Struttura Q&A: ogni sezione inizia con domanda in H2/H3 seguita da risposta diretta in 40-60 parole`);
bullet(T`FAQPage Schema: markup per tutte le domande frequenti`);
bullet(T`Risposta in prima frase: non nascondere la risposta sotto introduzioni lunghe`);
bullet(T`Liste e tabelle: per confronti prezzi, modelli, tempistiche`);

children.push(h3(T`GEO — Generative Engine Optimization`));
bullet(T`Contenuto "citation-ready": frasi complete, autonome, quotabili anche fuori contesto`);
bullet(T`Freshness: aggiorna contenuti ogni 30-90 giorni. L'AI preferisce contenuti freschi (in media 25.7% più recenti)`);
bullet(T`Fatti e fonti: includi statistiche, dati, confronti con fonti (es. "Apple ufficiale: 135€; da noi a partire da 80€")`);
bullet(T`Multi-source presence: essere citati su directory, blog, forum (Reddit, Quora), piattaforme recensioni`);

children.push(h3(T`LLMO — Large Language Model Optimization`));
bullet(T`llms.txt: aggiungi un file llms.txt per guidare i crawler AI (GPTBot, Google-Extended, PerplexityBot)`);
bullet(T`robots.txt: NON bloccare GPTBot e Google-Extended se vuoi essere citato`);
bullet(T`Semantic clustering: crea cluster di contenuti ("Cambio batteria iPhone" → pagine per iPhone 13, 14, 15, 16, 17, guide, FAQ, confronti)`);
bullet(T`Passage-based extraction: usa heading chiari, paragrafi brevi, bullet points`);

children.push(h2(T`3.4 Featured Snippets & Rich Results`));
p(T`Strategia per vincere lo Snippet "Quanto costa cambiare batteria iPhone...":`);
bullet(T`Domanda in H2/H3: esattamente la query target`);
bullet(T`Risposta diretta in 40-60 parole subito dopo l'heading`);
bullet(T`Tabella comparativa subito sotto (Apple Store vs Centro Riparazione)`);
bullet(T`Schema markup: FAQPage, HowTo, Table, Offer con PriceSpecification`);
bullet(T`E-E-A-T: mostra perché i prezzi sono competitivi, cita fonte Apple, includi testimonianze`);
bullet(T`Formato snippet-friendly: paragrafo breve, liste numerate, tabelle, video`);

// ===== 4. CRO =====
children.push(h1(T`4. CRO & Conversion Optimization`));

children.push(h2(T`4.1 Conversion Funnel Analysis`));
children.push(makeTable(
  [T`Step`, T`Canale`, T`Metrica Attesa`, T`Stato`],
  [
    [T`Awareness`, T`Ricerca locale Google`, T`CTR 2-5%`, T`⚠️ Migliorabile`],
    [T`Landing`, T`Homepage / Landing`, T`Bounce 40-55%`, T`✅ Buono`],
    [T`Interest`, T`Hero + Trust bar`, T`Scroll >60%`, T`✅ Buono`],
    [T`Desire`, T`Servizi, FAQ, Recensioni`, T`Time 1-2min`, T`✅ Ottimo`],
    [T`Action Primary`, T`Click-to-call / WhatsApp`, T`CVR 4-8%`, T`⚠️ Medio`],
    [T`Action Secondary`, T`Form preventivo`, T`CVR 1-2%`, T`❌ Basso`],
    [T`Action Tertiary`, T`Visita diretta`, T`CVR 2-4%`, T`⚠️ Manca "Apri in Maps"`],
  ],
  [1600, 2200, 2000, 2200]
));
p(T`Collo di bottiglia principale: su mobile (~75% del traffico locale), l'utente non ha un form istantaneo in above-the-fold. Deve scegliere tra "Chiama" (impegno alto) o "WhatsApp" (impegno medio). Manca una CTA a basso attrito.`);

children.push(h2(T`4.2 CTA Audit`));
children.push(makeTable(
  [T`CTA`, T`Posizione`, T`Copy`, T`Visibilità Mobile`, T`Voto`, T`Note`],
  [
    [T`Chiama Ora`, T`Hero`, T`"Chiama Ora"`, T`✅ Sì`, T`C+`, T`Numero non visibile nel bottone`],
    [T`WhatsApp`, T`Hero`, T`"💬 WhatsApp"`, T`✅ Sì`, T`B-`, T`Messaggio precompilato generico`],
    [T`Preventivo Gratuito`, T`Hero`, T`"Preventivo Gratuito"`, T`✅ Sì`, T`B`, T`Linka pagina /preventivo`],
    [T`Chiama Ora`, T`Header nav`, T`"Chiama Ora"`, T`❌ No`, T`C`, T`Non visibile su mobile`],
    [T`Chiama / WhatsApp`, T`Mobile sticky`, T`"Chiama Ora" / "WhatsApp"`, T`✅ Sempre`, T`A-`, T`Ottima posizione, manca numero visibile`],
    [T`CTA Banner`, T`Metà pagina`, T`"📞 351 502 2219"`, T`✅ Sì`, T`C+`, T`Numero sbagliato nel codice locale`],
    [T`Exit Popup`, T`Uscita`, T`"Chiama Ora: 011..."`, T`✅ Sì`, T`B`, T`Numero non aggiornato`],
    [T`Form Hero`, T`Hero right`, T`"Invia Preventivo Gratuito →"`, T`❌ No`, T`D`, T`FRICTION CRITICA`],
    [T`Scopri →`, T`Cards servizi`, T`"Scopri →"`, T`✅ Sì`, T`C`, T`Copy debole`],
  ],
  [1400, 1400, 2200, 1600, 800, 1200]
));

children.push(h2(T`4.3 Mobile UX Analysis`));
p(T`Traffico stimato mobile: 70-80% per query locali.`);
bullet(T`Form istantaneo nascosto (hidden md:block) — Su desktop visibile, su mobile nascosto. Fix: form compact o bottone WhatsApp precompilato in hero mobile.`);
bullet(T`Sticky header + top bar occupano ~120px — Hero CTA finisce sotto la piega. Fix: ridurre padding top bar su mobile.`);
bullet(T`Manca "Tap to call" prominente con numero visibile — Fix: mostrare 351 50 222 19 in grande sotto l'H1, cliccabile.`);
bullet(T`Mappa Google embed non lazy-load ottimale — Fix: placeholder statico o link "Apri in Maps" come CTA primaria.`);
bullet(T`Orari non aggiornati nel sorgente — Sito online dice "7 giorni su 7, 8:30-20:00". Codice locale dice "Domenica: Chiuso". Se deployato, è un danno reputazionale grave.`);
bullet(T`Manca "Aperto Ora" badge dinamico — Un badge verde "Aperto ora — Vieni senza appuntamento" aumenta l'urgenza.`);

children.push(h2(T`4.4 SERP CTR Optimization`));
p(T`Problemi attuali: title generico, non include "cambio batteria", modelli target, prezzo, indirizzo. Manca prezzo in meta ("da 39€" è un click-magnet). Manca location specifica ("Corso Allamano 17" o "Santa Rita"). Manca USP temporale ("30 min", "Senza Appuntamento", "7 giorni su 7").`);
p(T`Raccomandazioni Title/Meta:`);
children.push(para(run(T`Homepage:`, { bold: true })));
children.push(para(run(T`<title>Cambio Batteria iPhone Torino (13-17) da 39€ | 30 min — Corso Allamano 17</title>`, { font: { name: "Courier New" }, size: 18 })));
children.push(para(run(T`<meta name="description" content="Cambio batteria e schermo iPhone a Torino in 30 min. Corso Allamano 17, zona Santa Rita. Aperto 7/7, senza appuntamento. Chiama 351 50 222 19 o WhatsApp.">`, { font: { name: "Courier New" }, size: 18 })));
children.push(para(run(T`Pagina Cambio Batteria:`, { bold: true })));
children.push(para(run(T`<title>Cambio Batteria iPhone 15/16/17 Torino da 65€ | Garanzia 12 Mesi</title>`, { font: { name: "Courier New" }, size: 18 })));
children.push(para(run(T`<meta name="description" content="Sostituzione batteria iPhone 13, 14, 15, 16, 17 a Torino in 20-30 min. Prezzi da 39€ a 85€, garanzia 6-12 mesi. Corso Allamano 17. Preventivo WhatsApp.">`, { font: { name: "Courier New" }, size: 18 })));

children.push(h2(T`4.5 Friction Points`));
children.push(makeTable(
  [T`Friction`, T`Impatto`, T`Soluzione`],
  [
    [T`Form hero assente su mobile`, T`Alto`, T`Form compact o CTA WhatsApp precompilato in hero mobile`],
    [T`Numero telefono nascosto nelle CTA`, T`Medio`, T`Mostrare sempre 351 50 222 19 nel bottone`],
    [T`Dati incoerenti (online vs locale)`, T`Critico`, T`Allineare subito codice locale: telefono, indirizzo, orari`],
    [T`"Preventivo Gratuito" = pagina extra`, T`Medio`, T`Modal WhatsApp o form inline invece di navigare`],
    [T`Manca urgenza/scarcity`, T`Medio`, T`"Solo 5 slot liberi oggi" o "Diagnosi gratuita entro le 20:00"`],
    [T`Pagina contatti troppo testuale`, T`Medio`, T`Manca form e CTA grandi`],
    [T`Link recensioni rotto (placeholder)`, T`Medio`, T`Sostituire con link Google Business reale`],
    [T`Manca "Prenota Online" visibile`, T`Medio`, T`Promuoverlo in header`],
  ],
  [2800, 1600, 3600]
));

children.push(h2(T`4.6 A/B Test Recommendations`));
children.push(h3(T`Test A: Hero Mobile — Form vs WhatsApp CTA`));
p(T`Variante A: Form nome/telefono/messaggio visibile in hero su mobile. Variante B: Bottone "Richiedi Preventivo via WhatsApp" con messaggio precompilato. Metrica: Tasso di contatto. Ipotesi: WhatsApp vince su mobile per friction più bassa.`);
children.push(h3(T`Test B: Copy CTA Telefono`));
p(T`Variante A: "Chiama Ora" (attuale). Variante B: "📞 Parla con un Tecnico: 351 50 222 19". Metrica: Click-to-call rate. Ipotesi: Visibilità del numero aumenta click del 15-25%.`);
children.push(h3(T`Test C: Exit Intent Offer`));
p(T`Variante A: "Aspetta! Preventivo gratuito in 5 minuti". Variante B: "Aspetta! Sconto 10€ sul cambio batteria se contatti ora via WhatsApp". Metrica: Tasso conversione popup. Ipotesi: Offerta economica specifica batte il generico.`);
children.push(h3(T`Test D: Prezzi in Above-the-Fold`));
p(T`Variante A: Hero con copy generico "Intervento in 30 min". Variante B: Hero con badge prezzo "Cambio batteria iPhone 15 da 80€ — 30 min". Metrica: Scroll depth + click CTA. Ipotesi: Prezzo trasparente aumenta qualità del click.`);
children.push(h3(T`Test E: Mobile Sticky Bar a 3 bottoni`));
p(T`Variante A: 2 bottoni (Chiama / WhatsApp). Variante B: 1 bottone principale "Chatta su WhatsApp" full width + numero testuale. Metrica: Click-through rate sticky bar. Ipotesi: Un'unica CTA chiara batte la scelta multipla.`);

// ===== 5. PIANO D'AZIONE =====
children.push(h1(T`5. Piano d'Azione Prioritizzato`));

children.push(h2(T`Fase 1 — Fondamenta & Quick Wins (Settimana 1-2)`));
children.push(makeTable(
  [T`#`, T`Azione`, T`Impatto`, T`Sforzo`, T`Owner`],
  [
    ["1.1", T`Allineare codice locale con dati reali (telefono 351 50 222 19, indirizzo Corso Allamano 17, orari 7/7 8:30-20:00)`, T`🔴 Critico`, T`2h`, T`Dev`],
    ["1.2", T`Aggiungere numero visibile in ogni CTA (Chiama 351 50 222 19)`, T`🔴 Alto`, T`1h`, T`Dev`],
    ["1.3", T`Implementare Schema.org LocalBusiness + AggregateRating + FAQPage`, T`🔴 Alto`, T`3h`, T`Dev`],
    ["1.4", T`Aggiornare Title tag homepage con prezzi, modelli, indirizzo, "senza appuntamento"`, T`🔴 Alto`, T`1h`, T`SEO`],
    ["1.5", T`Aggiornare Meta Description con prezzi, location, CTA`, T`🔴 Alto`, T`1h`, T`SEO`],
    ["1.6", T`Aggiungere lang="it" al tag <html>`, T`🟡 Medio`, T`15min`, T`Dev`],
    ["1.7", T`Aggiungere alt text a tutte le immagini iPhone 14/15/16/17`, T`🟡 Medio`, T`2h`, T`SEO`],
    ["1.8", T`Aggiungere breadcrumb HTML visibile su tutte le pagine modello`, T`🟡 Medio`, T`2h`, T`Dev`],
    ["1.9", T`Inserire "Cambio Batteria" nel menu principale e footer`, T`🟡 Medio`, T`30min`, T`Dev`],
    ["1.10", T`Aggiungere fetchpriority="high" all'immagine hero`, T`🟢 Basso`, T`15min`, T`Dev`],
  ],
  [600, 3800, 1200, 1200, 1200]
));

children.push(h2(T`Fase 2 — Landing Page Verticali (Settimana 2-4)`));
children.push(makeTable(
  [T`#`, T`Azione`, T`Impatto`, T`Sforzo`, T`Owner`],
  [
    ["2.1", T`Creare /cambio-batteria-iphone-13-torino`, T`🔴 Alto`, T`4h`, T`Content`],
    ["2.2", T`Creare /cambio-batteria-iphone-14-torino`, T`🔴 Alto`, T`4h`, T`Content`],
    ["2.3", T`Creare /cambio-batteria-iphone-15-torino`, T`🔴 Alto`, T`4h`, T`Content`],
    ["2.4", T`Creare /cambio-batteria-iphone-16-torino`, T`🔴 Alto`, T`4h`, T`Content`],
    ["2.5", T`Creare /cambio-batteria-iphone-17-torino`, T`🔴 Alto`, T`4h`, T`Content`],
    ["2.6", T`Struttura ogni pagina: H1 con keyword, tabella prezzi, confronto Apple Store, FAQ schema, CTA WhatsApp precompilato, mappa embed`, T`🔴 Alto`, T`incl.`, T`Content`],
    ["2.7", T`Potenziare pagina generica /cambio-batteria-iphone-torino con tabella prezzi completa`, T`🟡 Medio`, T`2h`, T`Content`],
    ["2.8", T`Aggiungere tabella prezzi su pagine iPhone 16 e 17 esistenti`, T`🟡 Medio`, T`1h`, T`Content`],
    ["2.9", T`Aggiungere sezione FAQ su iPhone 16 e 17`, T`🟡 Medio`, T`1h`, T`Content`],
    ["2.10", T`Aggiornare Title/Meta di iPhone 16/17 con prezzi batteria`, T`🟡 Medio`, T`1h`, T`SEO`],
  ],
  [600, 3800, 1200, 1200, 1200]
));

children.push(h2(T`Fase 3 — Local SEO & AI Search (Settimana 3-6)`));
children.push(makeTable(
  [T`#`, T`Azione`, T`Impatto`, T`Sforzo`, T`Owner`],
  [
    ["3.1", T`Verificare e completare Google Business Profile al 100%`, T`🔴 Alto`, T`3h`, T`Local SEO`],
    ["3.2", T`Reclamare e verificare Bing Places for Business`, T`🟡 Medio`, T`1h`, T`Local SEO`],
    ["3.3", T`Audit NAP su tutte le directory italiane (Pagine Gialle, Virgilio, Yelp, etc.)`, T`🟡 Medio`, T`4h`, T`Local SEO`],
    ["3.4", T`Campagna recensioni — QR code, follow-up SMS/email post-servizio`, T`🔴 Alto`, T`3h`, T`Ops`],
    ["3.5", T`Google Posts settimanali su cambio batteria, offerte, novità`, T`🟡 Medio`, T`1h/sett`, T`Local SEO`],
    ["3.6", T`Caricare 10-15 foto di alta qualità su GBP`, T`🟡 Medio`, T`2h`, T`Ops`],
    ["3.7", T`Creare pagine/paragrafi per quartieri: Mirafiori, Pozzo Strada, San Paolo, Nizza, Parella`, T`🟡 Medio`, T`6h`, T`Content`],
    ["3.8", T`Implementare llms.txt per guidare AI crawlers`, T`🟢 Basso`, T`30min`, T`Dev`],
    ["3.9", T`Verificare robots.txt NON blocchi GPTBot e Google-Extended`, T`🟢 Basso`, T`15min`, T`Dev`],
    ["3.10", T`Aggiungere HowTo schema per processo sostituzione batteria`, T`🟡 Medio`, T`1h`, T`Dev`],
  ],
  [600, 3800, 1200, 1200, 1200]
));

children.push(h2(T`Fase 4 — Content Hub & Blog (Settimana 4-8)`));
children.push(makeTable(
  [T`#`, T`Azione`, T`Impatto`, T`Sforzo`, T`Owner`],
  [
    ["4.1", T`Articolo: "iPhone si spegne con batteria al 30%: cause e soluzione a Torino"`, T`🟡 Medio`, T`3h`, T`Content`],
    ["4.2", T`Articolo: "Batteria iPhone gonfia: pericoli e sostituzione urgente a Torino"`, T`🟡 Medio`, T`3h`, T`Content`],
    ["4.3", T`Articolo: "Quando cambiare la batteria iPhone: la soglia dell'80% spiegata"`, T`🟡 Medio`, T`3h`, T`Content`],
    ["4.4", T`Articolo: "iPhone 16 Pro: perché la batteria ufficiale costa 135€ (e come risparmiare a Torino)"`, T`🟡 Medio`, T`3h`, T`Content`],
    ["4.5", T`Landing: Confronto "Apple Store vs Centro Riparazione Torino"`, T`🟡 Medio`, T`3h`, T`Content`],
    ["4.6", T`Aggiornare post blog esistenti con prezzi 2026 e link interni a landing page`, T`🟢 Basso`, T`2h`, T`Content`],
    ["4.7", T`Aggiungere schema Article/BlogPosting a tutti i post`, T`🟢 Basso`, T`1h`, T`Dev`],
    ["4.8", T`Creare video "Come sostituiamo la batteria in 30 minuti" per YouTube`, T`🟡 Medio`, T`4h`, T`Ops`],
  ],
  [600, 3800, 1200, 1200, 1200]
));

children.push(h2(T`Fase 5 — CRO Avanzato & Automazione (Mese 2-3)`));
children.push(makeTable(
  [T`#`, T`Azione`, T`Impatto`, T`Sforzo`, T`Owner`],
  [
    ["5.1", T`Setup GA4 + eventi custom (click_to_call, click_whatsapp, form_submit)`, T`🔴 Alto`, T`3h`, T`Dev`],
    ["5.2", T`Widget WhatsApp fluttuante con messaggio proattivo`, T`🟡 Medio`, T`2h`, T`Dev`],
    ["5.3", T`Sistema prenotazione slot orari online`, T`🟡 Medio`, T`8h`, T`Dev`],
    ["5.4", T`Email/SMS reminder per preventivi non confermati`, T`🟡 Medio`, T`4h`, T`Ops`],
    ["5.5", T`Retargeting Meta/Google per visitatori pagina batteria`, T`🟡 Medio`, T`3h`, T`Ads`],
    ["5.6", T`A/B Test Hero Mobile (Form vs WhatsApp CTA)`, T`🟡 Medio`, T`2h`, T`CRO`],
    ["5.7", T`A/B Test Copy CTA Telefono`, T`🟢 Basso`, T`1h`, T`CRO`],
    ["5.8", T`A/B Test Exit Intent Offer`, T`🟢 Basso`, T`1h`, T`CRO`],
    ["5.9", T`Ottimizzare Core Web Vitals (LCP < 2.5s, INP < 200ms, CLS < 0.1)`, T`🟡 Medio`, T`4h`, T`Dev`],
    ["5.10", T`Convertire immagini in WebP/AVIF`, T`🟢 Basso`, T`2h`, T`Dev`],
  ],
  [600, 3800, 1200, 1200, 1200]
));

// ===== 6. CHECKLIST =====
children.push(h1(T`6. Checklist per Motore di Ricerca`));

children.push(h2(T`Google Search (Tradizionale + AI Overviews)`));
bullet(T`GBP verificato e completo al 100%`);
bullet(T`NAP identico su sito, GBP, directory italiane`);
bullet(T`Schema LocalBusiness + GeoCoordinates implementato`);
bullet(T`Landing page per ogni servizio + modello iPhone (13, 14, 15, 16, 17)`);
bullet(T`Homepage: 500+ parole, keyword locali naturali`);
bullet(T`Pagine servizio: 1.000+ parole, FAQ, prezzi, processo, testimonianze`);
bullet(T`Title tag: servizio + città + brand (< 60 caratteri)`);
bullet(T`Meta description: keyword + location + CTA (< 160 caratteri)`);
bullet(T`Mobile-first, PageSpeed 90+`);
bullet(T`Recensioni: target 20+ recensioni Google`);
bullet(T`Google Posts: 1/settimana`);
bullet(T`FAQPage schema su tutte le pagine servizio`);
bullet(T`HowTo schema per guide riparazione`);
bullet(T`Monitoraggio: Google Search Console, GA4, GBP Insights`);

children.push(h2(T`Bing (Tradizionale + Copilot)`));
bullet(T`Bing Places for Business reclamato e verificato`);
bullet(T`Sitemap sottoposta a Bing Webmaster Tools`);
bullet(T`robots.txt ottimizzato per Bingbot`);
bullet(T`Exact match keywords in title e H1`);
bullet(T`Social signals attivi (Facebook, X/Twitter)`);
bullet(T`Backlink da siti locali torinesi/italiani`);
bullet(T`Mobile Friendliness Test Bing superato`);
bullet(T`Site Scan Bing: fix errori tecnici`);
bullet(T`Structured data validato con Bing Markup Validator`);

children.push(h2(T`ChatGPT Search`));
bullet(T`robots.txt: NON bloccare GPTBot`);
bullet(T`Sitemap su Bing Webmaster Tools (ChatGPT usa Bing index)`);
bullet(T`Contenuto in formato Q&A con risposte in prima frase`);
bullet(T`FAQPage / HowTo / ItemList schema`);
bullet(T`Presenza su Reddit, Quora, forum tech italiani`);
bullet(T`Recensioni su Trustpilot, Google`);
bullet(T`Aggiornamento contenuti ogni 30-60 giorni`);
bullet(T`llms.txt per guidare AI crawlers`);
bullet(T`Server-side rendering o static HTML per pagine chiave`);

children.push(h2(T`Google Gemini`));
bullet(T`GBP ottimizzato (Gemini legge direttamente i dati GBP)`);
bullet(T`Presenza in Google Knowledge Graph (Organization schema)`);
bullet(T`YouTube channel con video riparazioni`);
bullet(T`Core Web Vitals ottimizzati`);
bullet(T`Google Reviews attive e gestite`);
bullet(T`Schema markup completo (Organization, LocalBusiness, FAQ, Review)`);
bullet(T`Contenuto multimodale: testo + immagini + video`);
bullet(T`Freshness: aggiornamenti frequenti`);

// ===== 7. RACCOMANDAZIONI FINALI =====
children.push(h1(T`7. Raccomandazioni Finali`));

children.push(h2(T`Per Batterie iPhone Serie 13, 14, 15`));
p(T`Questi modelli hanno domanda consolidata e competizione media. La strategia è:`);
bullet(T`Landing page dedicate con prezzi specifici per modello`);
bullet(T`Contenuto problema-soluzione ("batteria si scarica velocemente", "iPhone si spegne al 30%")`);
bullet(T`Confronto prezzi Apple Store — enfatizzare risparmio 40-60%`);
bullet(T`Recensioni specifiche per servizio batteria`);

children.push(h2(T`Per Batterie iPhone Serie 16, 17`));
p(T`Questi modelli hanno domanda crescente e meno competizione (molti competitor non hanno ancora aggiornato). La strategia è:`);
bullet(T`Essere i primi a creare contenuto dettagliato per iPhone 16/17 batteria`);
bullet(T`Catturare early adopters con contenuto "iPhone 17 batteria: quanto costa sostituirla a Torino"`);
bullet(T`Sfruttare il gap prezzi — Apple ufficiale 135€ vs 80€ del sito = risparmio 41%`);
bullet(T`Aggiornare contenuto ogni 30-60 giorni per segnalare freschezza`);

children.push(h2(T`Per Tutti i Motori di Ricerca`));
p(T`La stessa pagina ben ottimizzata può apparire in: Featured snippets (risposta diretta), AI Overviews (Google), People Also Ask (domande correlate), Risultati locali (Map Pack), Citazioni ChatGPT/Gemini (AI search).`);
p(T`La chiave: contenuto strutturato, NAP perfetto, recensioni attive, schema markup completo.`);

// Footer note
children.push(para(run(T`Report generato il 10 Giugno 2026 da analisi multi-team SEO per Riparazione iPhone Torino.`, { italics: true, color: palette.light, size: 18 }), {
  alignment: AlignmentType.CENTER,
  spacing: { before: 400 },
}));

// ===== BUILD DOCUMENT =====
const doc = new Document({
  features: { updateFields: true },
  sections: [{
    properties: {
      page: {
        margin: { top: 1440, bottom: 1440, left: 1440, right: 1440 },
      },
    },
    headers: {
      default: new Header({
        children: [para(run(T`SEO Master Report — Riparazione iPhone Torino`, { bold: true, color: palette.primary, size: 18 }), { alignment: AlignmentType.CENTER })],
      }),
    },
    footers: {
      default: new Footer({
        children: [para(new TextRun({ children: [PageNumber.CURRENT] }), { alignment: AlignmentType.CENTER })],
      }),
    },
    children,
  }],
});

const buffer = await Packer.toBuffer(doc);
fs.writeFileSync(outputPath, buffer);
