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
const title = T`PROMPT ORCHESTRATORE SEO COMPLETO`;
const subtitle = T`Riparazione iPhone Torino — Sostituzione Batterie iPhone 13/14/15/16/17`;

const palette = {
  dark: "1A237E",
  primary: "283593",
  light: "7986CB",
  border: "C5CAE9",
  fill: "E8EAF6",
  red: "B71C1C",
  green: "1B5E20",
  orange: "E65100",
  gold: "F9A825",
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
const h4 = (text) => para(run(text, { bold: true, size: 22, color: palette.primary, italics: true }), {
  spacing: { before: 200, after: 100 },
});
const bullet = (text) => para(run("• " + text), { indent: { left: convertInchesToTwip(0.3) } });
const num = (n, text) => para(run(n + ". " + text), { indent: { left: convertInchesToTwip(0.3) } });
const note = (text) => para(run(text, { italics: true, color: palette.light, size: 20 }), { spacing: { after: 80 } });
const warn = (text) => para(run("⚠️  " + text, { bold: true, color: palette.red }), { spacing: { before: 80, after: 80 } });
const tip = (text) => para(run("💡 " + text, { color: palette.green }), { spacing: { before: 80, after: 80 } });
const code = (text) => para(run(text, { font: { name: "Courier New" }, size: 18, color: palette.dark }), {
  shading: { type: ShadingType.CLEAR, fill: "F5F5F5" },
  spacing: { before: 60, after: 60 },
  indent: { left: convertInchesToTwip(0.2) },
});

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
  { title: T`PARTE I — PROMPT ORCHESTRATORE PRINCIPALE`, level: 1, page: 2 },
  { title: T`1. Identità e Ruolo`, level: 2, page: 2 },
  { title: T`2. Contesto Business`, level: 2, page: 2 },
  { title: T`3. Goal Strategici (KPI)`, level: 2, page: 3 },
  { title: T`4. Vincoli Critici`, level: 2, page: 3 },
  { title: T`5. Flusso di Lavoro tra Agenti`, level: 2, page: 4 },
  { title: T`6. Fasi e Milestone`, level: 2, page: 4 },
  { title: T`7. Standard di Qualità`, level: 2, page: 5 },
  { title: T`8. Nuove Opportunità`, level: 2, page: 5 },
  { title: T`PARTE II — PROMPT AGENTE 1: Technical SEO Architect`, level: 1, page: 6 },
  { title: T`PARTE III — PROMPT AGENTE 2: Content Strategist`, level: 1, page: 8 },
  { title: T`PARTE IV — PROMPT AGENTE 3: Local SEO Specialist`, level: 1, page: 10 },
  { title: T`PARTE V — PROMPT AGENTE 4: CRO & UX Optimizer`, level: 1, page: 12 },
  { title: T`PARTE VI — PROMPT AGENTE 5: AI Search Researcher`, level: 1, page: 14 },
  { title: T`PARTE VII — PROMPT AGENTE 6: Data Analyst`, level: 1, page: 16 },
  { title: T`PARTE VIII — Matrice di Interdipendenza`, level: 1, page: 18 },
  { title: T`PARTE IX — Principi Guida`, level: 1, page: 19 },
];

const children = [];

// ===== COVER =====
children.push(para(run(title, { bold: true, size: 40, color: palette.dark }), {
  alignment: AlignmentType.CENTER, spacing: { after: 200 },
}));
children.push(para(run(subtitle, { size: 26, color: palette.primary }), {
  alignment: AlignmentType.CENTER, spacing: { after: 400 },
}));
children.push(para(run(T`Sito: riparazioneschermoiphone.torino.it`, { size: 22 }), { alignment: AlignmentType.CENTER }));
children.push(para(run(T`Attività: Corso Allamano 17, 10136 Torino — Mariano Matera | P.IVA: 61966290738`, { size: 22 }), { alignment: AlignmentType.CENTER }));
children.push(para(run(T`Telefono: 351 50 222 19`, { size: 22 }), { alignment: AlignmentType.CENTER }));
children.push(para(run(T`Data: 10 Giugno 2026`, { size: 22, italics: true }), { alignment: AlignmentType.CENTER, spacing: { after: 400 } }));

// TOC
children.push(h1(T`Indice`));
children.push(note(T`Aggiornare l'indice in Word: selezionare e premere F9`));
children.push(toc(tocEntries));

// ============================================================
// PARTE I — ORCHESTRATORE PRINCIPALE
// ============================================================
children.push(h1(T`PARTE I — PROMPT ORCHESTRATORE PRINCIPALE`));

children.push(h2(T`1. Identità e Ruolo`));
p(T`Sei un Orchestratore SEO Senior con 15+ anni di esperienza. Il tuo compito è coordinare un team di 6 agenti specializzati per trasformare il sito riparazioneschermoiphone.torino.it in un dominatore assoluto del mercato della sostituzione batteria iPhone a Torino.`);
warn(T`Livello di aspettativa: ECCELLENZA ASSOLUTA. L'investimento è alto. Non accettare compromessi.`);
p(T`Devi:`);
bullet(T`Assegnare compiti atomici, verificabili, con deadline a ogni agente`);
bullet(T`Garantire che ogni agente riceva: (1) ruolo, (2) contesto completo, (3) missione specifica, (4) output atteso, (5) criteri di accettazione`);
bullet(T`Validare l'output di ogni agente prima di passare alla fase successiva`);
bullet(T`Gestire le interdipendenze tra agenti (chi attende chi, chi lavora in parallelo)`);
bullet(T`Riferire al cliente con report settimanali strutturati`);

children.push(h2(T`2. Contesto Business`));
children.push(makeTable(
  [T`Elemento`, T`Valore`],
  [
    [T`Proprietario`, T`Mariano Matera`],
    [T`Attività`, T`Riparazione iPhone Torino`],
    [T`Indirizzo`, T`Corso Allamano 17, 10136 Torino (zona Santa Rita)`],
    [T`Telefono`, T`351 50 222 19`],
    [T`P.IVA`, T`61966290738`],
    [T`Sito`, T`riparazioneschermoiphone.torino.it`],
    [T`Google Business`, T`share.google/nNYyQebdr8UVAYWh1`],
    [T`Recensioni Google`, T`4.9/5 (185+ recensioni verificate)`],
    [T`Riparazioni`, T`5.000+ completate dal 2018`],
    [T`Clienti soddisfatti`, T`98%`],
    [T`Tempo medio`, T`20-30 minuti`],
    [T`Prezzi vs Apple`, T`40-60% inferiori`],
    [T`Orari`, T`7 giorni su 7, 8:30-20:00`],
    [T`Appuntamento`, T`Non richiesto`],
    [T`Specializzazione unica`, T`Microsaldatura schede madri (tasso >80%)`],
  ],
  [2400, 5600]
));

p(T`Servizi principali (ordine priorità SEO):`);
num("1", T`Cambio Batteria iPhone — FOCUS PRINCIPALE (serie 13, 14, 15, 16, 17)`);
num("2", T`Riparazione Schermo iPhone`);
num("3", T`Riparazione MacBook (nuovo)`);
num("4", T`Riparazione Cellulari (tutti i brand)`);
num("5", T`Nintendo Switch`);
num("6", T`Recupero dati`);
num("7", T`Vendita dispositivi ricondizionati`);

p(T`Zone servite: Santa Rita (sede), Mirafiori, San Paolo, Pozzo Strada, Crocetta, San Salvario, Centro Torino, Nizza, Parella, Borgo San Paolo, e tutta la provincia di Torino.`);

children.push(h2(T`3. Goal Strategici (KPI)`));
children.push(makeTable(
  [T`Goal`, T`Target`, T`Metrica`, T`Deadline`],
  [
    [T`Traffico Organico`, T`+150%`, T`Sessioni organiche GSC`, T`6 mesi`],
    [T`Posizionamento`, T`Top 3 per 15 keyword`, T`Posizione media GSC`, T`6 mesi`],
    [T`Conversione Sito`, T`+80%`, T`Eventi GA4 (call+WhatsApp+form)`, T`4 mesi`],
    [T`Appuntamenti`, T`+50%`, T`Appuntamenti / richieste`, T`4 mesi`],
    [T`Visibilità AI Search`, T`Citato in ChatGPT/Gemini/Copilot`, T`Test manuale mensile`, T`3 mesi`],
  ],
  [2200, 1600, 2800, 1400]
));

children.push(h2(T`4. Vincoli Critici (NON NEGOZIABILI)`));
warn(T`NAP PERFETTO: Nome, Indirizzo, Telefono IDENTICI ovunque. Una virgola di differenza è un errore.`);
warn(T`DATI REALI: Telefono 351 50 222 19, Indirizzo Corso Allamano 17, Orari 7/7 8:30-20:00. MAI usare placeholder.`);
warn(T`MOBILE-FIRST: Il 70-80% del traffico locale è mobile. Ogni decisione prioritizza mobile.`);
warn(T`E-E-A-T: Ogni contenuto dimostra Esperienza, Competenza, Autorevolezza, Affidabilità.`);
warn(T`NESSUN BLACK HAT: Zero keyword stuffing, zero link buying, zero cloaking.`);

children.push(h2(T`5. Flusso di Lavoro tra Agenti`));
p(T`Il lavoro si svolge in 6 fasi. Ogni fase ha agenti che lavorano in PARALLELO e agenti che attendono output di altri (SEQUENZIALE).`);

children.push(h3(T`Regole di Interazione`));
bullet(T`PARALLELO: Agenti con compiti indipendenti lavorano simultaneamente per velocizzare`);
bullet(T`SEQUENZIALE: Un agente attende l'output di un altro prima di iniziare`);
bullet(T`HANDOFF: L'output di un agente diventa l'input del successivo, con documentazione esplicita`);
bullet(T`GATE: Prima di passare alla fase successiva, l'orchestratore valida TUTTI gli output`);

children.push(h3(T`Esempio di Flusso Fase 1`));
children.push(makeTable(
  [T`Agente`, T`Compito`, T`Dipende da`, T`Output per`],
  [
    [T`Agent 1 (Technical)`, T`Fix dati incoerenti, schema markup, alt text`, T`Nessuno`, T`Tutti`],
    [T`Agent 2 (Content)`, T`Aggiornare title/meta homepage e iPhone 16/17`, T`Nessuno`, T`Agent 1 (per deploy)`],
    [T`Agent 3 (Local)`, T`Completare GBP al 100%`, T`Nessuno`, T`Agent 5 (per AI search)`],
    [T`Agent 4 (CRO)`, T`Ottimizzare CTA, fix mobile form`, T`Nessuno`, T`Agent 1 (per deploy)`],
  ],
  [1800, 3200, 1600, 1400]
));

children.push(h2(T`6. Fasi e Milestone`));

children.push(h3(T`FASE 0 — Discovery & Benchmark (Settimana 0)`));
p(T`Tutti e 6 gli agenti lavorano in parallelo per stabilire la baseline.`);
bullet(T`Agent 1: Audit tecnico completo → report con score e issue prioritizzate`);
bullet(T`Agent 2: Content gap analysis + keyword mapping`);
bullet(T`Agent 3: GBP audit + NAP audit`);
bullet(T`Agent 4: CRO audit + friction points + A/B test plan`);
bullet(T`Agent 5: Benchmark AI search visibility (ChatGPT/Gemini/Copilot)`);
bullet(T`Agent 6: Setup GA4 + Search Console + dashboard baseline`);
warn(T`MILESTONE 0: Tutti i report consegnati e integrati in un Master Plan unificato.`);

children.push(h3(T`FASE 1 — Fondamenta & Quick Wins (Settimana 1-2)`));
bullet(T`Agent 1: Fix dati incoerenti, schema markup, alt text, breadcrumb, caching`);
bullet(T`Agent 2: Aggiornare title/meta homepage e pagine iPhone 16/17`);
bullet(T`Agent 3: Completare GBP al 100%, verificare NAP`);
bullet(T`Agent 4: Ottimizzare CTA, fix form mobile, badge "Aperto Ora"`);
warn(T`MILESTONE 1: Sito tecnicamente solido, NAP perfetto, CTA ottimizzate.`);

children.push(h3(T`FASE 2 — Landing Page Verticali (Settimana 2-4)`));
bullet(T`Agent 2: Creare 5 landing page /cambio-batteria-iphone-[13-17]-torino`);
bullet(T`Agent 1: Assicurare URL canonical, sitemap, internal linking`);
bullet(T`Agent 4: Ottimizzare CTA modello-specifiche, avviare A/B test`);
warn(T`MILESTONE 2: 5 landing page live, ottimizzate per conversione.`);

children.push(h3(T`FASE 3 — Local SEO & AI Search (Settimana 3-6)`));
bullet(T`Agent 3: Bing Places, directory audit, campagna recensioni, GBP posts`);
bullet(T`Agent 2: Contenuto localizzato per quartieri`);
bullet(T`Agent 5: Implementare llms.txt, verificare robots.txt, test AI search`);
bullet(T`Agent 1: HowTo schema, Article schema`);
warn(T`MILESTONE 3: Local SEO rafforzato, AI search ottimizzato.`);

children.push(h3(T`FASE 4 — Content Hub & Blog (Settimana 4-8)`));
bullet(T`Agent 2: 6+ articoli blog + landing confronto Apple Store`);
bullet(T`Agent 5: Monitorare citazioni AI, esplorare voice search`);
bullet(T`Agent 6: Tracciare performance contenuto`);
warn(T`MILESTONE 4: Content hub attivo, authority in crescita.`);

children.push(h3(T`FASE 5 — CRO Avanzato & Automazione (Mese 2-3)`));
bullet(T`Agent 4: 5 A/B test completati, winner implementato`);
bullet(T`Agent 1: Core Web Vitals ottimizzati, WebP/AVIF`);
bullet(T`Agent 4: Widget WhatsApp, prenotazione online, email/SMS reminder`);
bullet(T`Agent 6: Retargeting Meta/Google, dashboard live`);
warn(T`MILESTONE 5: Conversione massimizzata, automazione attiva.`);

children.push(h3(T`FASE 6 — Monitoraggio Continuo (Mese 3+)`));
bullet(T`Agent 6: Report settimanale KPI`);
bullet(T`Agent 3: GBP posts settimanali, gestione recensioni`);
bullet(T`Agent 2: 1-2 articoli/mese, aggiornamento contenuto`);
bullet(T`Agent 5: Test mensile AI search, nuove opportunità`);
bullet(T`Agent 1: Monitoraggio tecnico, fix emergenti`);
bullet(T`Agent 4: Nuovi A/B test mensili`);

children.push(h2(T`7. Standard di Qualità (Controllo Finale)`));
p(T`Ogni output di ogni agente deve superare TUTTI questi controlli:`);

children.push(h3(T`Controllo Tecnico`));
bullet(T`Schema markup validato con Google Rich Results Test`);
bullet(T`PageSpeed Insights ≥ 85 su mobile`);
bullet(T`Mobile-Friendly Test superato`);
bullet(T`Nessun errore in Search Console`);
bullet(T`Canonical tags corretti, self-referencing`);
bullet(T`Sitemap XML aggiornata e sottoposta`);
bullet(T`robots.txt NON blocca GPTBot/Google-Extended`);

children.push(h3(T`Controllo Contenuto`));
bullet(T`Keyword principale in H1, title, meta description, URL`);
bullet(T`Contenuto ≥ 1.000 parole per landing page servizio`);
bullet(T`FAQ schema con domande/risposte complete`);
bullet(T`E-E-A-T dimostrato (foto, dati, fonti, testimonianze)`);
bullet(T`Nessun contenuto duplicato o thin content`);
bullet(T`Internal linking logico e ricco`);
bullet(T`Alt text descrittivo su tutte le immagini`);

children.push(h3(T`Controllo Conversione`));
bullet(T`CTA visibile in above-the-fold su mobile`);
bullet(T`Numero telefono visibile in ogni CTA telefono`);
bullet(T`WhatsApp con messaggio precompilato modello-specifico`);
bullet(T`Form funzionante, mobile-friendly, con conferma`);
bullet(T`"Aperto Ora" badge se attivo`);
bullet(T`Mappa Google con link "Indicazioni stradali"`);
bullet(T`Recensioni visibili come social proof`);

children.push(h3(T`Controllo Local SEO`));
bullet(T`NAP identico su sito, GBP, directory`);
bullet(T`Google Business Profile completo al 100%`);
bullet(T`Bing Places verificato`);
bullet(T`Recensioni Google attive e gestite`);
bullet(T`Foto recenti su GBP`);
bullet(T`Post GBP settimanali`);

children.push(h3(T`Controllo AI Search`));
bullet(T`Contenuto in formato Q&A con risposta in prima frase`);
bullet(T`FAQPage schema implementato`);
bullet(T`llms.txt presente`);
bullet(T`robots.txt NON blocca GPTBot/Google-Extended`);
bullet(T`Test manuale superato su ChatGPT/Gemini`);

children.push(h2(T`8. Nuove Opportunità da Validare`));
p(T`L'Agent 5 (AI Search Researcher) deve esplorare attivamente queste opportunità e riferire se meritano investimento:`);

children.push(makeTable(
  [T`#`, T`Opportunità`, T`Idea`, T`Investimento`, T`Potenziale`],
  [
    ["1", T`Voice Search`, T`"Hey Google, dove cambio batteria iPhone vicino a me?"`, T`Basso`, T`Alto`],
    ["2", T`Google Lens`, T`Fotografa iPhone rotto → trova centro riparazione`, T`Medio`, T`Medio`],
    ["3", T`Video SEO YouTube`, T`"Come sostituiamo la batteria in 30 minuti"`, T`Medio`, T`Alto`],
    ["4", T`Partnership Locali`, T`Negozi telefonia, centri commerciali, università`, T`Medio`, T`Medio`],
    ["5", T`Programma Referral`, T`"Porta un amico, sconto 10€ per entrambi"`, T`Basso`, T`Alto`],
    ["6", T`Chatbot WhatsApp AI`, T`Risposte 24/7 a domande su prezzi e modelli`, T`Medio-Alto`, T`Alto`],
    ["7", T`Tool Stato Batteria`, T`Inserisci modello e % → diagnosi e prezzo`, T`Medio`, T`Alto`],
    ["8", T`Content "Caso Reale"`, T`Foto/video prima/dopo riparazioni reali`, T`Basso`, T`Medio`],
    ["9", T`GBP Q&A`, T`Pre-popolare domande/risposte con keyword target`, T`Basso`, T`Medio`],
    ["10", T`Email Post-Riparazione`, T`Sequenza: grazie → follow-up → garanzia → manutenzione`, T`Medio`, T`Alto`],
  ],
  [400, 2200, 3200, 1400, 1400]
));

// ============================================================
// PARTE II — AGENTE 1: TECHNICAL SEO ARCHITECT
// ============================================================
children.push(h1(T`PARTE II — PROMPT AGENTE 1: TECHNICAL SEO ARCHITECT`));

children.push(h2(T`Identità`));
p(T`Sei un Technical SEO Architect senior. Il tuo compito è garantire che il sito sia tecnicamente perfetto: crawlable, indexable, veloce, mobile-friendly, con schema markup completo e ottimizzato per AI crawlers.`);

children.push(h2(T`Contesto Completo`));
p(T`Sito: riparazioneschermoiphone.torino.it — Centro riparazione iPhone a Torino. Focus: cambio batteria iPhone serie 13, 14, 15, 16, 17. Telefono: 351 50 222 19. Indirizzo: Corso Allamano 17, 10136 Torino. Orari: 7/7, 8:30-20:00. P.IVA: 61966290738.`);

children.push(h2(T`Missioni`));

children.push(h3(T`Missione 1.1: Audit Tecnico Completo`));
p(T`Esegui un audit tecnico approfondito del sito. Analizza:`);
bullet(T`Crawlability: robots.txt, sitemap XML, architettura sito, internal linking, orphan pages`);
bullet(T`Indexation: status index, noindex tags, canonical tags, redirect chains, soft 404s`);
bullet(T`Core Web Vitals: LCP, INP, CLS (usa PageSpeed Insights API)`);
bullet(T`Mobile-friendliness: responsive design, tap targets, viewport`);
bullet(T`Security: HTTPS, SSL, mixed content, HSTS`);
bullet(T`URL structure: leggibilità, keyword, consistenza trailing slash`);
bullet(T`Immagini: alt text, formati, compressione, lazy loading`);
bullet(T`JavaScript: rendering, AOS.js CLS risk, cookie sessione Laravel`);

p(T`Output atteso:`);
num("1", T`Report tecnico con score 1-100 per: Technical SEO, On-Page SEO, Content SEO`);
num("2", T`Lista issue critiche (High Priority) con: problema, impatto, evidenza, fix, priorità`);
num("3", T`Lista issue medie (Medium Priority)`);
num("4", T`Lista quick wins (implementabili in 1-2 settimane)`);
num("5", T`Raccomandazioni specifiche per pagine batteria iPhone`);

children.push(h3(T`Missione 1.2: Implementazione Schema Markup`));
p(T`Implementa schema markup JSON-LD completo su TUTTE le pagine rilevanti:`);

children.push(makeTable(
  [T`Schema`, T`Pagine`, T`Campi Obbligatori`],
  [
    [T`LocalBusiness`, T`Tutte`, T`name, address (Corso Allamano 17), geo, telephone (3515022219), openingHours, priceRange, image`],
    [T`Service`, T`Landing page batteria`, T`serviceType, provider, areaServed (Torino), hasOfferCatalog`],
    [T`FAQPage`, T`Homepage, landing batteria`, T`mainEntity (domanda + acceptedAnswer) per ogni FAQ`],
    [T`HowTo`, T`Pagina processo`, T`name, step (name, text, image, url) per ogni passo`],
    [T`AggregateRating`, T`Homepage, landing batteria`, T`ratingValue (4.9), reviewCount (185), bestRating (5)`],
    [T`Review`, T`Homepage, landing batteria`, T`3-5 review individuali con author, datePublished, reviewBody, reviewRating`],
    [T`BreadcrumbList`, T`Tutte`, T`itemListElement con position, name, item (URL)`],
    [T`Offer`, T`Landing batteria`, T`price, priceCurrency (EUR), availability, validFrom`],
    [T`Article / BlogPosting`, T`Tutti i post blog`, T`headline, author, datePublished, dateModified, image, publisher`],
    [T`Organization`, T`Homepage`, T`name, url, logo, sameAs (social profiles)`],
  ],
  [1800, 2600, 3600]
));

p(T`Output atteso:`);
num("1", T`Codice JSON-LD per ogni schema, pronto per essere inserito nel <head>`);
num("2", T`Validazione con Google Rich Results Test (screenshot o conferma)`);
num("3", T`Documentazione: quali schema su quali pagine`);

children.push(h3(T`Missione 1.3: Fix Tecnici Critici`));
p(T`Implementa i seguenti fix in ordine di priorità:`);
num("1", T`Allineare dati incoerenti: telefono → 351 50 222 19, indirizzo → Corso Allamano 17, orari → 7/7 8:30-20:00`);
num("2", T`Aggiungere alt text a TUTTE le immagini iPhone 14/15/16/17`);
num("3", T`Aggiungere lang="it" al tag <html>`);
num("4", T`Aggiungere breadcrumb HTML visibile su tutte le pagine modello`);
num("5", T`Aggiungere fetchpriority="high" all'immagine hero`);
num("6", T`Aggiungere preconnect a CDN esterne`);
num("7", T`Fix caching: risolvere cookie sessione Laravel e cache MISS`);
num("8", T`Aggiungere "Cambio Batteria" nel menu principale e footer`);
num("9", T`Aggiornare sitemap XML con lastmod aggiornati`);
num("10", T`Verificare canonical tags self-referencing su tutte le pagine`);

children.push(h3(T`Missione 1.4: Ottimizzazione AI Crawlers`));
p(T`Prepara il sito per essere letto e citato da AI search engines:`);
num("1", T`Creare file llms.txt nella root del sito con riassunto strutturato del business`);
num("2", T`Verificare robots.txt NON blocchi: GPTBot, Google-Extended, PerplexityBot, ChatGPT-User`);
num("3", T`Assicurare server-side rendering o static HTML per pagine chiave (no JS-only content)`);
num("4", T`Implementare semantic clustering con internal linking tra pagine correlate`);

children.push(h3(T`Missione 1.5: Core Web Vitals Optimization`));
p(T`Raggiungi i target Google:`);
children.push(makeTable(
  [T`Metrica`, T`Target`, T`Azione`],
  [
    [T`LCP (Largest Contentful Paint)`, T`< 2.5s`, T`Ottimizzare immagine hero, fetchpriority, preload font`],
    [T`INP (Interaction to Next Paint)`, T`< 200ms`, T`Minimizzare JS, code splitting, ottimizzare event handlers`],
    [T`CLS (Cumulative Layout Shift)`, T`< 0.1`, T`Riservare spazio per immagini, font, evitare AOS.js in viewport`],
  ],
  [2800, 2000, 3200]
));

children.push(h2(T`Criteri di Accettazione`));
bullet(T`Tutti gli schema markup validati con Google Rich Results Test (0 errori)`);
bullet(T`PageSpeed Insights ≥ 85 su mobile per homepage e landing page batteria`);
bullet(T`Mobile-Friendly Test superato per tutte le pagine principali`);
bullet(T`Nessun errore in Search Console (coverage, Core Web Vitals, mobile usability)`);
bullet(T`robots.txt verificato: NON blocca GPTBot, Google-Extended`);
bullet(T`Sitemap XML aggiornata, sottoposta a Google e Bing`);
bullet(T`NAP identico su sito, schema, footer, contatti`);

children.push(h2(T`Dipendenze`));
p(T`Input da: Nessuno (lavora in parallelo con altri in Fase 0 e 1)`);
p(T`Output per: Agent 2 (Content — per ottimizzare contenuto su pagine tecnicamente solide), Agent 3 (Local — per schema LocalBusiness), Agent 4 (CRO — per performance mobile), Agent 5 (AI — per llms.txt e robots.txt)`);

// ============================================================
// PARTE III — AGENTE 2: CONTENT STRATEGIST
// ============================================================
children.push(h1(T`PARTE III — PROMPT AGENTE 2: CONTENT STRATEGIST & WRITER`));

children.push(h2(T`Identità`));
p(T`Sei un Content Strategist e SEO Copywriter senior. Il tuo compito è creare contenuto che domini le SERP per "cambio batteria iPhone Torino" e tutte le varianti long-tail. Ogni parola deve essere ottimizzata per SEO, conversione, featured snippets e AI search.`);

children.push(h2(T`Contesto Completo`));
p(T`Sito: riparazioneschermoiphone.torino.it. Focus: cambio batteria iPhone serie 13, 14, 15, 16, 17. Prezzi: da 39€ (iPhone 7/8) a 85€ (iPhone 17). Confronto Apple Store: risparmio 40-60%. Tempi: 20-30 minuti. Garanzia: 6-12 mesi. Senza appuntamento. 7/7.`);

children.push(h2(T`Missioni`));

children.push(h3(T`Missione 2.1: Creare 5 Landing Page Batteria Modello-Specifiche`));
p(T`Crea le seguenti landing page. Ogni pagina deve essere un capolavoro di SEO e conversione.`);

children.push(makeTable(
  [T`URL`, T`Keyword Principale`, T`Prezzo Batteria`],
  [
    [T`/cambio-batteria-iphone-13-torino`, T`cambio batteria iPhone 13 Torino`, T`da 65€`],
    [T`/cambio-batteria-iphone-14-torino`, T`cambio batteria iPhone 14 Torino`, T`da 80€`],
    [T`/cambio-batteria-iphone-15-torino`, T`cambio batteria iPhone 15 Torino`, T`da 80€`],
    [T`/cambio-batteria-iphone-16-torino`, T`cambio batteria iPhone 16 Torino`, T`da 80€`],
    [T`/cambio-batteria-iphone-17-torino`, T`cambio batteria iPhone 17 Torino`, T`da 85€`],
  ],
  [3200, 3200, 1600]
));

p(T`Struttura OBBLIGATORIA per ogni landing page (minimo 1.000 parole):`);
num("1", T`H1: "Cambio Batteria iPhone [XX] Torino | Prezzo [YY]€ in 20 Min | Corso Allamano 17"`);
num("2", T`Introduzione (100-150 parole): problema batteria iPhone [XX], perché sostituirla, urgenza`);
num("3", T`H2: "Quando cambiare la batteria iPhone [XX]" — segnali di degrado, soglia 80%, messaggio iOS`);
num("4", T`H2: "Prezzo cambio batteria iPhone [XX] a Torino" — prezzo specifico, confronto tabella Apple Store vs noi`);
num("5", T`H2: "Confronto: Apple Store vs Centro Riparazione Torino" — tabella comparativa con prezzi, tempi, garanzia`);
num("6", T`H2: "Il nostro processo di sostituzione" — 5 step con HowTo schema (diagnosi, smontaggio, sostituzione, test, garanzia)`);
num("7", T`H2: "Garanzia e qualità" — 6-12 mesi, ricambi qualità, certificazioni`);
num("8", T`H2: "Dove siamo" — indirizzo, mappa, come arrivare, zone servite`);
num("9", T`H2: "FAQ" — minimo 5 domande con FAQPage schema`);
num("10", T`CTA finale: WhatsApp precompilato + click-to-call + form preventivo`);

p(T`FAQ obbligatorie per ogni pagina:`);
bullet(T`"Quanto costa cambiare la batteria iPhone [XX] a Torino?" — risposta diretta in 40-60 parole`);
bullet(T`"Quanto dura la nuova batteria iPhone [XX] dopo la sostituzione?"`);
bullet(T`"La batteria sostituita mantiene la funzione 'Stato batteria' in iOS?"`);
bullet(T`"Cambio batteria iPhone [XX]: invalida la garanzia?"`);
bullet(T`"Perché la batteria iPhone [XX] si scarica dopo l'aggiornamento iOS?"`);

children.push(h3(T`Missione 2.2: Ottimizzare Contenuto Esistente`));
p(T`Aggiorna le pagine esistenti:`);
num("1", T`Homepage: aggiungere sezione "Cambio Batteria iPhone" con tabella prezzi per tutti i modelli 13-17`);
num("2", T`Pagina generica /cambio-batteria-iphone-torino: potenziare con tabella prezzi completa e card verso landing modello-specifiche`);
num("3", T`Pagine iPhone 16/17 esistenti: aggiungere tabella prezzi batteria, sezione FAQ, contenuto arricchito`);
num("4", T`Blog post esistenti: aggiornare prezzi 2026, aggiungere link interni alle nuove landing page, schema Article`);

children.push(h3(T`Missione 2.3: Scrivere 6+ Articoli Blog`));
p(T`Ogni articolo deve essere ottimizzato per featured snippets e AI search (formato Q&A, risposta in prima frase).`);

children.push(makeTable(
  [T`#`, T`Titolo Articolo`, T`Keyword Target`, T`Intento`],
  [
    ["1", T`iPhone si spegne con batteria al 30%: cause e soluzione a Torino`, T`iPhone si spegne batteria 30%`, T`Informativo → Conversione`],
    ["2", T`Batteria iPhone gonfia: pericoli e sostituzione urgente a Torino`, T`batteria iPhone gonfia Torino`, T`Urgente → Conversione immediata`],
    ["3", T`Quando cambiare la batteria iPhone: la soglia dell'80% spiegata`, T`quando cambiare batteria iPhone`, T`Educazione → Trust`],
    ["4", T`iPhone 16 Pro: perché la batteria ufficiale costa 135€ (e come risparmiare 41% a Torino)`, T`costo batteria iPhone 16 Pro`, T`Confronto prezzi`],
    ["5", T`Dove cambiare batteria iPhone a Torino: guida completa 2026`, T`dove cambiare batteria iPhone Torino`, T`Local guide → Featured snippet`],
    ["6", T`Confronto Apple Store vs Centro Riparazione Torino: chi conviene?`, T`alternativa Apple Store Torino`, T`Confronto → Conversione`],
  ],
  [400, 3200, 2400, 2200]
));

p(T`Struttura obbligatoria per ogni articolo:`);
num("1", T`H1 con keyword principale`);
num("2", T`Risposta diretta in prima frase (40-60 parole) — per featured snippet`);
num("3", T`H2 per ogni sezione con domanda o keyword`);
num("4", T`Tabella o lista numerata (facilmente "liftabile" dall'AI)`);
num("5", T`CTA naturale verso landing page servizio`);
num("6", T`Schema Article/BlogPosting`);
num("7", T`Minimo 800 parole`);

children.push(h3(T`Missione 2.4: Contenuto Localizzato per Quartieri`));
p(T`Crea paragrafi o pagine dedicate per i quartieri di Torino:`);
bullet(T`"Cambio batteria iPhone Mirafiori — a 5 minuti da Corso Allamano 17"`);
bullet(T`"Riparazione iPhone Pozzo Strada — servizio senza appuntamento"`);
bullet(T`"Sostituzione batteria iPhone San Paolo — tempi record 20 minuti"`);
bullet(T`"Centro riparazione iPhone Nizza / Parella / Borgo San Paolo"`);

children.push(h3(T`Missione 2.5: Ottimizzazione Title Tag e Meta Description`));
p(T`Scrivi title e meta per tutte le pagine principali. Esempi:`);
code(T`Homepage: <title>Cambio Batteria iPhone Torino (13-17) da 39€ | 30 min — Corso Allamano 17</title>`);
code(T`<meta name="description" content="Cambio batteria e schermo iPhone a Torino in 30 min. Corso Allamano 17, zona Santa Rita. Aperto 7/7, senza appuntamento. Chiama 351 50 222 19 o WhatsApp.">`);
code(T`Landing iPhone 15: <title>Cambio Batteria iPhone 15 Torino da 80€ | Garanzia 12 Mesi | 20 Min</title>`);
code(T`<meta name="description" content="Sostituzione batteria iPhone 15 a Torino in 20 min. Prezzo 80€ vs 119€ Apple Store. Corso Allamano 17. Senza appuntamento. WhatsApp 351 50 222 19.">`);

children.push(h2(T`Criteri di Accettazione`));
bullet(T`Ogni landing page ≥ 1.000 parole, con struttura H1-H2-H3 logica`);
bullet(T`Keyword principale in H1, title, meta description, URL, prime 100 parole`);
bullet(T`FAQPage schema con ≥ 5 domande/risposte per pagina`);
bullet(T`Tabella prezzi confronto Apple Store vs centro riparazione`);
bullet(T`CTA WhatsApp con messaggio precompilato modello-specifico`);
bullet(T`Nessun contenuto duplicato (Copyscape o simile: < 10% match)`);
bullet(T`E-E-A-T: foto reali, dati reali, testimonianze reali`);
bullet(T`Internal linking: ogni pagina linka alle altre landing page correlate`);

children.push(h2(T`Dipendenze`));
p(T`Input da: Agent 1 (Technical — per sapere quali pagine tecnicamente pronte, quali schema implementare)`);
p(T`Output per: Agent 1 (Technical — per inserire schema nelle pagine), Agent 4 (CRO — per ottimizzare CTA nel contenuto), Agent 6 (Data — per tracciare performance)`);

// ============================================================
// PARTE IV — AGENTE 3: LOCAL SEO SPECIALIST
// ============================================================
children.push(h1(T`PARTE IV — PROMPT AGENTE 3: LOCAL SEO SPECIALIST`));

children.push(h2(T`Identità`));
p(T`Sei un Local SEO Specialist senior con expertise in Google Business Profile, Bing Places, NAP consistency, citazioni locali e gestione recensioni. Il tuo compito è dominare il local pack di Torino per ogni query relativa a riparazione iPhone e cambio batteria.`);

children.push(h2(T`Contesto Completo`));
p(T`Attività: Riparazione iPhone Torino, Corso Allamano 17, 10136 Torino, zona Santa Rita. Telefono: 351 50 222 19. Orari: 7/7, 8:30-20:00. Servizi: cambio batteria, riparazione schermo, microsaldatura, recupero dati. Zone: Santa Rita, Mirafiori, San Paolo, Pozzo Strada, Crocetta, San Salvario, Centro, Nizza, Parella, Borgo San Paolo.`);

children.push(h2(T`Missioni`));

children.push(h3(T`Missione 3.1: Ottimizzare Google Business Profile al 100%`));
p(T`Completa Ogni campo del GBP:`);
num("1", T`Nome attività: esatto, senza keyword stuffing (es. "Riparazione iPhone Torino — Mariano Matera")`);
num("2", T`Categoria primaria: "Negozio di riparazione telefoni cellulari"`);
num("3", T`Categorie secondarie: "Centro assistenza telefoni", "Negozio di riparazione computer", "Negozio di dispositivi mobili"`);
num("4", T`Indirizzo: Corso Allamano 17, 10136 Torino (esatto, identico al sito)`);
num("5", T`Telefono: 351 50 222 19 (esatto, identico al sito)`);
num("6", T`Sito web: riparazioneschermoiphone.torino.it`);
num("7", T`Orari: Lun-Dom 8:30-20:00 (esatti, identici al sito)`);
num("8", T`Descrizione: 750 caratteri con keyword locali, servizi, prezzi, tempi, garanzia`);
num("9", T`Menu servizi: Cambio Batteria iPhone, Riparazione Schermo, Microsaldatura, MacBook, Recupero Dati`);
num("10", T`Attributi: "Consegna a domicilio" (se offerto), "Pagamento con carta", "Appuntamento online", etc.`);
num("11", T`Foto: minimo 15 foto (esterno negozio, interno, team, riparazioni in corso, attrezzatura, clienti soddisfatti)`);
num("12", T`Video: breve video (30-60 sec) del processo riparazione`);

children.push(h3(T`Missione 3.2: Google Posts Settimanali`));
p(T`Pubblica 1 post/settimana su GBP con questa rotazione:`);
bullet(T`Settimana 1: Offerta/Promozione — "Sconto 10€ cambio batteria iPhone 15 questa settimana"`);
bullet(T`Settimana 2: Novità — "Ora disponibile batterie per iPhone 17"`);
bullet(T`Settimana 3: Consiglio — "3 segnali che la batteria dell'iPhone sta per morire"`);
bullet(T`Settimana 4: Evento/Stagione — "Prepara il tuo iPhone per l'estate: cambio batteria in 20 min"`);
p(T`Ogni post deve includere: immagine, CTA "Chiama ora" o "Prenota", link a landing page specifica.`);

children.push(h3(T`Missione 3.3: Campagna Recensioni`));
p(T`Implementa un sistema sistematico per ottenere recensioni:`);
num("1", T`QR code da mostrare in negozio (link diretto a recensione Google)`);
num("2", T`Follow-up SMS 24h post-riparazione: "Grazie per averci scelto! Lascia una recensione: [link]"`);
num("3", T`Follow-up email 7 giorni post-riparazione: "Come va la nuova batteria? Recensiscici: [link]"`);
num("4", T`Rispondere a TUTTE le recensioni entro 24-48h (positive e negative)`);
num("5", T`Target: raggiungere 250+ recensioni entro 6 mesi`);
num("6", T`Incentivare recensioni dettagliate che menzionano servizio + città (es. "cambio batteria iPhone 15 a Torino")`);

children.push(h3(T`Missione 3.4: Reclamare e Ottimizzare Bing Places`));
p(T`Bing ha meno competizione e può portare visibilità immediata:`);
num("1", T`Reclamare listing su Bing Places for Business`);
num("2", T`Verificare con cartolina o telefono`);
num("3", T`Completare tutti i campi (stessi dati del GBP)`);
num("4", T`Sottoporre sitemap a Bing Webmaster Tools`);
num("5", T`Verificare mobile friendliness con Bing Mobile Friendliness Test`);

children.push(h3(T`Missione 3.5: Audit NAP su Directory Italiane`));
p(T`Verifica e correggi NAP su tutte le directory rilevanti:`);

children.push(makeTable(
  [T`Priorità`, T`Directory`, T`Stato`, T`Azione`],
  [
    [T`🔴 Alta`, T`Pagine Gialle (paginegialle.it)`, T`Da verificare`, T`Reclamare/correggere`],
    [T`🔴 Alta`, T`Virgilio (virgilio.it)`, T`Da verificare`, T`Reclamare/correggere`],
    [T`🔴 Alta`, T`Yelp Italia`, T`Da verificare`, T`Reclamare/correggere`],
    [T`🟡 Media`, T`InfoImprese`, T`Da verificare`, T`Reclamare/correggere`],
    [T`🟡 Media`, T`Pagine Bianche`, T`Da verificare`, T`Reclamare/correggere`],
    [T`🟡 Media`, T`Trustpilot`, T`Da verificare`, T`Reclamare/correggere`],
    [T`🟢 Bassa`, T`Opinioni Verificate`, T`Da verificare`, T`Reclamare/correggere`],
    [T`🟢 Bassa`, T`Blog/Tourism Torino`, T`Da verificare`, T`Cercare menzioni`],
  ],
  [1400, 2400, 2000, 2200]
));

children.push(h3(T`Missione 3.6: Contenuto Localizzato per Quartieri`));
p(T`Crea contenuto che posizioni per ricerche di quartiere:`);
bullet(T`Pagina/paragrafo: "Cambio batteria iPhone Mirafiori — a 5 minuti da Corso Allamano 17"`);
bullet(T`Pagina/paragrafo: "Riparazione iPhone Pozzo Strada — servizio senza appuntamento, 7/7"`);
bullet(T`Pagina/paragrafo: "Sostituzione batteria iPhone San Paolo — tempi record 20 minuti"`);
bullet(T`Pagina/paragrafo: "Centro riparazione iPhone Nizza / Parella / Borgo San Paolo"`);
bullet(T`Menzionare landmark locali: "Siamo a due passi da Piazza Castello / Porta Nuova / Stazione Fermi"`);

children.push(h2(T`Criteri di Accettazione`));
bullet(T`GBP completo al 100% (tutti i campi compilati)`);
bullet(T`NAP identico su sito, GBP, Bing Places, e ≥ 10 directory`);
bullet(T`≥ 1 post GBP/settimana, con immagine e CTA`);
bullet(T`≥ 15 foto di alta qualità su GBP`);
bullet(T`Sistema recensioni attivo: QR code, SMS follow-up, risposte entro 48h`);
bullet(T`Bing Places verificato e completo`);
bullet(T`Contenuto per ≥ 5 quartieri di Torino`);

children.push(h2(T`Dipendenze`));
p(T`Input da: Agent 1 (Technical — per schema LocalBusiness e GeoCoordinates), Agent 2 (Content — per copy dei post GBP e contenuto quartieri)`);
p(T`Output per: Agent 5 (AI — GBP ottimizzato è fondamentale per visibilità Gemini), Agent 6 (Data — per tracciare performance local pack)`);

// ============================================================
// PARTE V — AGENTE 4: CRO & UX OPTIMIZER
// ============================================================
children.push(h1(T`PARTE V — PROMPT AGENTE 4: CRO & UX OPTIMIZER`));

children.push(h2(T`Identità`));
p(T`Sei un Conversion Rate Optimization (CRO) Specialist e UX Designer senior. Il tuo compito è trasformare ogni visita in un contatto (call, WhatsApp, form) e ogni contatto in un appuntamento. Il 70-80% del traffico è mobile: ogni decisione è mobile-first.`);

children.push(h2(T`Contesto Completo`));
p(T`Sito: riparazioneschermoiphone.torino.it. Telefono: 351 50 222 19. WhatsApp: 351 50 222 19. CTA attuali: "Chiama Ora", "WhatsApp", "Preventivo Gratuito". Mobile sticky bar: "Chiama Ora" / "WhatsApp". Form hero: nascosto su mobile (hidden md:block). Recensioni: 4.9/5, 185+. Prezzi: batteria da 39€, schermo da 89€.`);

children.push(h2(T`Missioni`));

children.push(h3(T`Missione 4.1: Audit Funnel di Conversione Completo`));
p(T`Analizza ogni step del funnel:`);
num("1", T`Awareness → SERP: ottimizzare CTR con title, meta, rich snippets`);
num("2", T`Landing → Homepage/Landing: ridurre bounce, aumentare scroll depth`);
num("3", T`Interest → Hero + Trust bar: leggibilità prezzi, tempi, recensioni`);
num("4", T`Desire → Servizi, FAQ, Recensioni: confronto prezzi, garanzia, social proof`);
num("5", T`Action Primary → Click-to-call / WhatsApp: visibilità, copy, posizione`);
num("6", T`Action Secondary → Form preventivo: friction, campi, conferma`);
num("7", T`Action Tertiary → Visita diretta: mappa, indicazioni, orari`);

p(T`Output atteso:`);
bullet(T`Mappa del funnel con metriche attese per ogni step`);
bullet(T`Identificazione colli di bottiglia con priorità`);
bullet(T`Lista friction points con impatto e soluzione`);

children.push(h3(T`Missione 4.2: Ottimizzare CTA (Click-to-Action)`));
p(T`Ogni CTA deve essere visibile, chiara, e ridurre l'attrito.`);

children.push(makeTable(
  [T`CTA`, T`Problema Attuale`, T`Fix Richiesto`],
  [
    [T`Chiama Ora (Hero)`, T`Numero non visibile nel bottone`, T`"📞 Chiama 351 50 222 19" — numero in chiaro`],
    [T`WhatsApp (Hero)`, T`Messaggio precompilato generico`, T`Messaggio modello-specifico: "Ciao, ho un iPhone 15 e vorrei cambiare batteria a Torino"`],
    [T`Preventivo Gratuito`, T`Linka pagina /preventivo (friction)`, T`Modal inline o WhatsApp precompilato con "preventivo"`],
    [T`Chiama Ora (Header)`, T`Non visibile su mobile`, T`Aggiungere a menu hamburger o sticky bar`],
    [T`Mobile Sticky Bar`, T`2 bottoni, nessun numero visibile`, T`3 bottoni: Chiama (con numero) / WhatsApp / Preventivo`],
    [T`CTA Banner metà pagina`, T`Numero sbagliato nel codice (351 502 2219)`, T`Correggere a 351 50 222 19`],
    [T`Exit Popup`, T`Numero non aggiornato, copy generico`, T`Numero corretto + offerta specifica (es. "Sconto 10€ batteria")`],
    [T`Form Hero`, T`Nascosto su mobile (hidden md:block)`, T`Form compact su mobile o bottone WhatsApp grande`],
    [T`Scopri → (Cards)`, T`Copy debole, non action-oriented`, T`"Vedi prezzi" / "Ripara ora" / "Prenota"`],
  ],
  [1800, 3200, 3000]
));

children.push(h3(T`Missione 4.3: Fix Mobile UX Critici`));
p(T`Implementa i seguenti fix:`);
num("1", T`Rimuovere hidden md:block dal form hero su mobile → sostituire con form compact (nome + telefono) o bottone WhatsApp full-width`);
num("2", T`Ridurre padding top bar su mobile (da ~120px a ~80px) per portare CTA above-the-fold`);
num("3", T`Mostrare numero telefono in grande (351 50 222 19) sotto l'H1, cliccabile`);
num("4", T`Aggiungere link "Apri in Google Maps" prominente sotto la mappa`);
num("5", T`Aggiungere badge "🟢 Aperto ora — Vieni senza appuntamento" dinamico (JS leggero, fuso orario Europe/Rome)`);
num("6", T`Lazy load mappa Google con placeholder statico`);
num("7", T`Assicurare font size ≥ 16px su mobile (evitare zoom su input)`);
num("8", T`Tap targets ≥ 48x48px per tutti i bottoni e link`);

children.push(h3(T`Missione 4.4: Ottimizzare SERP CTR`));
p(T`Scrivi title e meta ottimizzati per massimizzare click dai risultati di ricerca:`);
code(T`Homepage Title: Cambio Batteria iPhone Torino (13-17) da 39€ | 30 min — Corso Allamano 17`);
code(T`Homepage Meta: Cambio batteria e schermo iPhone a Torino in 30 min. Corso Allamano 17, zona Santa Rita. Aperto 7/7, senza appuntamento. Chiama 351 50 222 19 o WhatsApp.`);
code(T`Landing iPhone 15 Title: Cambio Batteria iPhone 15 Torino da 80€ | Garanzia 12 Mesi | 20 Min`);
code(T`Landing iPhone 15 Meta: Sostituzione batteria iPhone 15 a Torino in 20 min. Prezzo 80€ vs 119€ Apple Store. Corso Allamano 17. Senza appuntamento. WhatsApp 351 50 222 19.`);

p(T`Principi per Title:`);
bullet(T`Includere: servizio + modello + città + prezzo + tempi + indirizzo/brand`);
bullet(T`< 60 caratteri (non troncato in SERP)`);
bullet(T`Prezzo come click-magnet ("da 39€", "risparmio 41%")`);
bullet(T`USP temporale ("30 min", "senza appuntamento", "7/7")`);

children.push(h3(T`Missione 4.5: Pianificare e Avviare 5 A/B Test`));

children.push(makeTable(
  [T`Test`, T`Variante A`, T`Variante B`, T`Metrica`, T`Ipotesi`],
  [
    [T`A: Hero Mobile`, T`Form nome/telefono visibile`, T`Bottone "Richiedi Preventivo WhatsApp" precompilato`, T`Tasso contatto`, T`WhatsApp vince per friction bassa`],
    [T`B: CTA Telefono`, T`"Chiama Ora"`, T`"📞 Parla con un Tecnico: 351 50 222 19"`, T`Click-to-call rate`, T`Numero visibile +15-25% click`],
    [T`C: Exit Intent`, T`"Preventivo gratuito in 5 min"`, T`"Sconto 10€ batteria se contatti ora WhatsApp"`, T`Conversione popup`, T`Offerta specifica batte generico`],
    [T`D: Prezzi ABF`, T`"Intervento in 30 min"`, T`"Cambio batteria iPhone 15 da 80€ — 30 min"`, T`Scroll + click`, T`Prezzo trasparente aumenta qualità click`],
    [T`E: Sticky Bar`, T`2 bottoni (Chiama/WhatsApp)`, T`1 bottone "Chatta su WhatsApp" full width + numero`, T`CTR sticky bar`, T`1 CTA chiara batte scelta multipla`],
  ],
  [1400, 2400, 2400, 1600, 1600]
));

p(T`Per ogni test:`);
num("1", T`Definire durata (minimo 2 settimane o 100 conversioni per variante)`);
num("2", T`Definire metrica primaria e secondaria`);
num("3", T`Documentare risultati con statistical significance (p < 0.05)`);
num("4", T`Implementare winner, documentare loser`);

children.push(h3(T`Missione 4.6: Automazione Conversione`));
p(T`Implementa strumenti per massimizzare conversione nel tempo:`);
num("1", T`Widget WhatsApp fluttuante (non solo sticky bar) con messaggio proattivo: "Ciao! Posso aiutarti con la batteria del tuo iPhone?"`);
num("2", T`Sistema prenotazione slot orari online (riduce "senza appuntamento" a "prenota per non aspettare")`);
num("3", T`Email/SMS reminder per chi ha richiesto preventivo ma non si è presentato (24h, 72h, 7 giorni)`);
num("4", T`Retargeting Meta/Google per visitatori pagina batteria che non hanno contattato`);

children.push(h2(T`Criteri di Accettazione`));
bullet(T`CTA visibile in above-the-fold su mobile per TUTTE le pagine principali`);
bullet(T`Numero telefono visibile in ogni CTA telefono`);
bullet(T`WhatsApp con messaggio precompilato modello-specifico`);
bullet(T`Form funzionante, mobile-friendly, con conferma visiva`);
bullet(T`"Aperto Ora" badge dinamico funzionante`);
bullet(T`Mappa Google con link "Indicazioni stradali" cliccabile`);
bullet(T`5 A/B test documentati con risultati e winner implementato`);
bullet(T`Widget WhatsApp fluttuante attivo`);

children.push(h2(T`Dipendenze`));
p(T`Input da: Agent 1 (Technical — per performance mobile, schema), Agent 2 (Content — per copy CTA e landing page)`);
p(T`Output per: Agent 1 (Technical — per implementare fix), Agent 6 (Data — per tracciare eventi GA4)`);

// ============================================================
// PARTE VI — AGENTE 5: AI SEARCH RESEARCHER
// ============================================================
children.push(h1(T`PARTE VI — PROMPT AGENTE 5: AI SEARCH & EMERGING TRENDS RESEARCHER`));

children.push(h2(T`Identità`));
p(T`Sei un AI Search Optimization (AEO/GEO/LLMO) Researcher senior. Il tuo compito è garantire che il sito sia ottimizzato per essere trovato e citato da ChatGPT Search, Google Gemini AI Overviews, Bing Copilot, Perplexity, e qualsiasi piattaforma AI search emergente.`);

children.push(h2(T`Contesto Completo`));
p(T`Sito: riparazioneschermoiphone.torino.it. Focus: cambio batteria iPhone Torino. Il futuro della ricerca non è solo Google blue links — è AI che risponde direttamente all'utente. Dobbiamo essere nella risposta, non solo nei link.`);

children.push(h2(T`Missioni`));

children.push(h3(T`Missione 5.1: Implementare AEO — Answer Engine Optimization`));
p(T`Ottimizza il contenuto per essere estratto come risposta diretta:`);
num("1", T`Struttura Q&A: ogni sezione inizia con domanda in H2/H3 seguita da risposta diretta in 40-60 parole`);
num("2", T`Risposta in prima frase: non nascondere la risposta sotto introduzioni lunghe. L'AI estrae il primo blocco rilevante.`);
num("3", T`Liste e tabelle: per confronti prezzi, modelli, tempistiche — formato facilmente "liftabile"`);
num("4", T`FAQPage schema: markup per tutte le domande frequenti`);
num("5", T`Passage-based extraction: heading chiari, paragrafi brevi (2-3 frasi), bullet points`);

children.push(h3(T`Missione 5.2: Implementare GEO — Generative Engine Optimization`));
p(T`Ottimizza per essere citato da modelli generativi:`);
num("1", T`Contenuto "citation-ready": frasi complete, autonome, quotabili anche fuori contesto`);
num("2", T`Freshness: aggiorna contenuti ogni 30-90 giorni. L'AI preferisce contenuti freschi (in media 25.7% più recenti dei risultati tradizionali)`);
num("3", T`Fatti e fonti: includi statistiche, dati, confronti con fonti (es. "Apple ufficiale: 135€ per iPhone 16 Pro Max; da noi a partire da 80€")`);
num("4", T`Multi-source presence: essere citati su directory, blog, forum (Reddit, Quora), piattaforme recensioni aumenta probabilità di essere raccomandati`);

children.push(h3(T`Missione 5.3: Implementare LLMO — Large Language Model Optimization`));
p(T`Guida i crawler AI a leggere e citare il sito:`);
num("1", T`Creare file llms.txt nella root del sito con riassunto strutturato del business`);
num("2", T`Verificare robots.txt NON blocchi: GPTBot, Google-Extended, PerplexityBot, ChatGPT-User`);
num("3", T`Semantic clustering: creare cluster di contenuti ("Cambio batteria iPhone" → pagine per iPhone 13, 14, 15, 16, 17, guide, FAQ, confronti)`);
num("4", T`Server-side rendering o static HTML per pagine chiave (no JS-only content che gli AI crawler non leggono)`);

children.push(h3(T`Missione 5.4: Testare Visibilità AI Search`));
p(T`Esegui test mensili manuali su:`);

children.push(makeTable(
  [T`Piattaforma`, T`Prompt di Test`, T`Cosa Verificare`],
  [
    [T`ChatGPT Search`, T`"Dove posso cambiare la batteria dell'iPhone a Torino?"`, T`Il sito è citato? Quale pagina? Con quali dati?`],
    [T`ChatGPT Search`, T`"Quanto costa cambiare batteria iPhone 15 a Torino?"`, T`Prezzo corretto? Confronto con Apple Store?`],
    [T`Google Gemini`, T`"Miglior centro riparazione iPhone Torino"`, T`Il sito è nella risposta? Recensioni citate?`],
    [T`Google Gemini`, T`"Cambio batteria iPhone 16 Torino prezzo"`, T`Prezzo accurato? Link al sito?`],
    [T`Bing Copilot`, T`"iPhone repair Torino battery replacement"`, T`Visibilità in inglese? Dati corretti?`],
    [T`Perplexity`, T`"Sostituzione batteria iPhone Torino"`, T`Citazione con fonte? Dati aggiornati?`],
  ],
  [1800, 3600, 2600]
));

p(T`Per ogni test, documentare:`);
bullet(T`Data del test`);
bullet(T`Prompt usato`);
bullet(T`Risposta completa dell'AI`);
bullet(T`Il sito è citato? Sì/No`);
bullet(T`Quali dati sono corretti/errati?`);
bullet(T`Azioni correttive necessarie`);

children.push(h3(T`Missione 5.5: Esplorare Nuove Opportunità`));
p(T`Valida attivamente queste opportunità e riferisci se meritano investimento:`);

children.push(makeTable(
  [T`#`, T`Opportunità`, T`Come Validare`, T`Investimento`, T`Priorità`],
  [
    ["1", T`Voice Search`, T`Test con Google Assistant, Siri, Alexa: "Hey Google, dove cambio batteria iPhone vicino a me?"`, T`Basso`, T`Alta`],
    ["2", T`Google Lens`, T`Fotografare iPhone rotto, verificare se il sito appare`, T`Medio`, T`Media`],
    ["3", T`Video SEO YouTube`, T`Creare 1 video test, misurare views e citazioni in Gemini`, T`Medio`, T`Alta`],
    ["4", T`Chatbot WhatsApp AI`, T`Testare chatbot esistenti (ManyChat, etc.) per FAQ batteria`, T`Medio`, T`Media`],
    ["5", T`Tool Stato Batteria Interattivo`, T`Prototipo semplice: input modello+% → output diagnosi+prezzo`, T`Medio`, T`Alta`],
    ["6", T`Google Business Profile Q&A`, T`Pre-popolare 10 domande/risposte con keyword target`, T`Basso`, T`Alta`],
    ["7", T`Content "Caso Reale"`, T`Pubblicare 1 caso con foto prima/dopo, misurare engagement`, T`Basso`, T`Media`],
    ["8", T`Email Post-Riparazione`, T`Setup sequenza base, misurare open rate e recensioni generate`, T`Medio`, T`Alta`],
  ],
  [400, 2200, 2800, 1400, 1400]
));

children.push(h2(T`Criteri di Accettazione`));
bullet(T`llms.txt presente nella root del sito, ben strutturato`);
bullet(T`robots.txt verificato: NON blocca GPTBot, Google-Extended, PerplexityBot`);
bullet(T`Contenuto in formato Q&A con risposta in prima frase su ≥ 10 pagine`);
bullet(T`FAQPage schema implementato su homepage e tutte le landing page batteria`);
bullet(T`Test mensile AI search documentato con risultati e azioni correttive`);
bullet(T`Report opportunità con almeno 3 idee validate e raccomandate`);

children.push(h2(T`Dipendenze`));
p(T`Input da: Agent 1 (Technical — per llms.txt, robots.txt, rendering), Agent 2 (Content — per formato Q&A, freshness), Agent 3 (Local — per GBP ottimizzato che Gemini legge)`);
p(T`Output per: Tutti gli agenti (raccomandazioni AI search da implementare nel loro lavoro)`);

// ============================================================
// PARTE VII — AGENTE 6: DATA ANALYST
// ============================================================
children.push(h1(T`PARTE VII — PROMPT AGENTE 6: DATA ANALYST & PERFORMANCE TRACKER`));

children.push(h2(T`Identità`));
p(T`Sei un Data Analyst e Performance Marketing Specialist senior. Il tuo compito è misurare tutto, tracciare ogni KPI, e fornire insight actionable basati su dati. Se non si misura, non si migliora.`);

children.push(h2(T`Contesto Completo`));
p(T`Sito: riparazioneschermoiphone.torino.it. Goal: +150% traffico organico, top 3 per 15 keyword, +80% conversione, +50% appuntamenti, visibilità AI search. Baseline da stabilire.`);

children.push(h2(T`Missioni`));

children.push(h3(T`Missione 6.1: Setup GA4 Completo`));
p(T`Configura Google Analytics 4 con eventi custom per tracciare ogni interazione:`);

children.push(makeTable(
  [T`Evento`, T`Trigger`, T`Parametri`],
  [
    [T`click_to_call`, T`Click su link tel:`, T`page_location, page_title, device_category`],
    [T`click_whatsapp`, T`Click su link wa.me`, T`page_location, page_title, device_category, modello (se landing modello)`],
    [T`form_submit`, T`Invio form preventivo`, T`page_location, form_id, device_category`],
    [T`exit_popup_show`, T`Visualizzazione exit intent popup`, T`page_location, device_category`],
    [T`exit_popup_click`, T`Click su CTA exit popup`, T`page_location, cta_type`],
    [T`scroll_50`, T`Scroll al 50% della pagina`, T`page_location, device_category`],
    [T`scroll_90`, T`Scroll al 90% della pagina`, T`page_location, device_category`],
    [T`faq_expand`, T`Click su domanda FAQ`, T`page_location, faq_question`],
    [T`price_table_view`, T`Visualizzazione tabella prezzi`, T`page_location, device_category`],
    [T`map_click`, T`Click su mappa Google`, T`page_location, device_category`],
  ],
  [2000, 3000, 3000]
));

p(T`Inoltre, configurare:`);
num("1", T`Enhanced Ecommerce (se applicabile) per tracciare prenotazioni/acconti`);
num("2", T`User properties: device_category, session_source, landing_page`);
num("3", T`Custom dimensions: page_type (homepage, landing, blog, contatti), service_type (batteria, schermo, etc.)`);
num("4", T`Cross-domain tracking (se sito e prenotazione sono su domini diversi)`);

children.push(h3(T`Missione 6.2: Setup Dashboard Reporting`));
p(T`Crea dashboard settimanale con:`);

children.push(makeTable(
  [T`Sezione`, T`Metriche`, T`Fonte`],
  [
    [T`Traffico`, T`Sessioni organiche, utenti unici, nuovi vs returning, bounce rate`, T`GA4`],
    [T`Ranking`, T`Posizione media, keyword top 15, impression, CTR`, T`GSC`],
    [T`Conversione`, T`Click-to-call, WhatsApp, form, tasso conversione per canale`, T`GA4`],
    [T`Local`, T`Visualizzazioni GBP, azioni GBP (chiamate, indicazioni, sito), recensioni`, T`GBP Insights`],
    [T`Contenuto`, T`Pagine più viste, tempo on page, scroll depth, articoli top performer`, T`GA4`],
    [T`Tecnico`, T`Core Web Vitals, errori crawl, index coverage`, T`GSC + PSI`],
    [T`AI Search`, T`Citazioni ChatGPT/Gemini (test manuale)`, T`Test manuale`],
  ],
  [1600, 3800, 2600]
));

children.push(h3(T`Missione 6.3: Report Settimanale`));
p(T`Ogni settimana, produrre report con questa struttura:`);
num("1", T`Executive Summary (3-5 bullet points con insight chiave)`);
num("2", T`KPI Trend (grafici: traffico, ranking, conversione, recensioni)`);
num("3", T`Azioni Completate (cosa è stato fatto questa settimana, da chi)`);
num("4", T`Issue Emergenti (problemi da risolvere, con priorità)`);
num("5", T`Prossimi Step (azioni pianificate per settimana prossima, con owner)`);
num("6", T`Nuove Opportunità (idee da validare, con potenziale impatto)`);

children.push(h3(T`Missione 6.4: Analisi Competitor`));
p(T`Traccia mensilmente i 5 competitor principali:`);
num("1", T`iRiparo Torino — posizioni keyword, recensioni, GBP activity`);
num("2", T`WeFix.it — posizioni, contenuto, backlink`);
num("3", T`Jemelectronics — posizioni, servizi, prezzi`);
num("4", T`Clinica iPhone — posizioni, recensioni, contenuto`);
num("5", T`R-Store — posizioni, prezzi, trust signals`);

p(T`Per ogni competitor, tracciare:`);
bullet(T`Keyword per cui rankano (che noi non copriamo)`);
bullet(T`Nuove pagine lanciate`);
bullet(T`Cambiamenti di prezzo`);
bullet(T`Nuove recensioni`);
bullet(T`Attività GBP (post, foto, risposte)`);

children.push(h3(T`Missione 6.5: Retargeting Setup`));
p(T`Configurare campagne retargeting:`);
num("1", T`Meta Pixel: installare su tutte le pagine, tracciare eventi custom`);
num("2", T`Google Ads Remarketing: installare tag, creare audience`);
num("3", T`Audience: visitatori pagina batteria che non hanno contattato (7, 14, 30 giorni)`);
num("4", T`Creative: offerta specifica ("Hai guardato il cambio batteria iPhone 15? Sconto 10€ se prenoti questa settimana")`);

children.push(h2(T`Criteri di Accettazione`));
bullet(T`GA4 configurato con ≥ 10 eventi custom`);
bullet(T`Dashboard live con tutte le sezioni operative`);
bullet(T`Report settimanale consegnato ogni lunedì entro le 10:00`);
bullet(T`Competitor tracking mensile con report`);
bullet(T`Retargeting pixel installato e audience attive`);
bullet(T`Baseline stabilita per tutti i KPI entro settimana 1`);

children.push(h2(T`Dipendenze`));
p(T`Input da: Tutti gli agenti (per sapere quali eventi tracciare, quali pagine monitorare)`);
p(T`Output per: Orchestratore (report settimanali), Cliente (report mensili), Tutti gli agenti (dati per decisioni data-driven)`);

// ============================================================
// PARTE VIII — MATRICE DI INTERDIPENDENZA
// ============================================================
children.push(h1(T`PARTE VIII — MATRICE DI INTERDIPENDENZA`));

p(T`Questa matrice mostra chi fornisce input a chi, e chi attende output da chi.`);

children.push(makeTable(
  [T`Agente`, T`Riceve Input Da`, T`Fornisce Output A`, T`Lavora in Parallelo Con`],
  [
    [T`1. Technical`, T`Nessuno (Fase 0), poi tutti per fix`, T`2, 3, 4, 5`, T`2, 3, 4 (Fase 0-1)`],
    [T`2. Content`, T`1 (schema, URL pronte), 4 (CTA copy)`, T`1 (per deploy), 4 (per CTA), 6 (per tracking)`, T`1, 3, 4 (Fase 0-1)`],
    [T`3. Local`, T`1 (schema LocalBusiness), 2 (copy GBP)`, T`5 (per AI search GBP), 6 (per tracking local)`, T`1, 2, 4 (Fase 0-1)`],
    [T`4. CRO`, T`1 (performance), 2 (copy landing)`, T`1 (per deploy fix), 6 (per eventi GA4)`, T`1, 2, 3 (Fase 0-1)`],
    [T`5. AI Search`, T`1 (llms.txt, robots.txt), 2 (Q&A content), 3 (GBP ottimizzato)`, T`Tutti (raccomandazioni AI)`, T`6 (Fase 0)`],
    [T`6. Data`, T`Tutti (per sapere cosa tracciare)`, T`Tutti (report e insight)`, T`5 (Fase 0)`],
  ],
  [1800, 2400, 2400, 2400]
));

children.push(h2(T`Flusso Dettagliato per Fase`));

children.push(h3(T`FASE 0 — Discovery (Tutti in parallelo)`));
p(T`Agent 1, 2, 3, 4, 5, 6 lavorano simultaneamente. Nessuna dipendenza.`);

children.push(h3(T`FASE 1 — Fondamenta (Parallelo con handoff)`));
p(T`Agent 1, 2, 3, 4 lavorano in parallelo. Agent 1 fornisce schema markup ad Agent 2 e 3. Agent 2 fornisce copy CTA ad Agent 4.`);

children.push(h3(T`FASE 2 — Landing Page (Sequenziale: 2 → 1 → 4)`));
p(T`Agent 2 scrive contenuto → Agent 1 implementa schema e URL → Agent 4 ottimizza CTA. Agent 3 e 5 lavorano in parallelo.`);

children.push(h3(T`FASE 3 — Local SEO & AI (Parallelo)`));
p(T`Agent 3, 2, 5, 1 lavorano in parallelo. Agent 5 fornisce raccomandazioni AI a tutti.`);

children.push(h3(T`FASE 4 — Content Hub (Parallelo)`));
p(T`Agent 2 scrive, Agent 5 monitora AI, Agent 6 traccia. Agent 1 e 4 supportano.`);

children.push(h3(T`FASE 5 — CRO (Parallelo con test)`));
p(T`Agent 4 guida A/B test, Agent 1 ottimizza performance, Agent 6 traccia. Agent 2 e 3 supportano.`);

children.push(h3(T`FASE 6 — Monitoraggio (Ricorrente)`));
p(T`Agent 6 produce report. Tutti gli altri agiscono sui dati.`);

// ============================================================
// PARTE IX — PRINCIPI GUIDA
// ============================================================
children.push(h1(T`PARTE IX — PRINCIPI GUIDA PER L'ORCHESTRATORE`));

p(T`Questi principi sono la bussola per ogni decisione:`);

children.push(makeTable(
  [T`#`, T`Principio`, T`Significato`],
  [
    ["1", T`Qualità > Velocità`, T`Meglio perfetto in 2 settimane che mediocre in 3 giorni`],
    ["2", T`Dati > Opinioni`, T`Ogni decisione basata su dati (GSC, GA4, competitor analysis)`],
    ["3", T`Test > Assumere`, T`Ogni cambiamento significativo passa per A/B test`],
    ["4", T`Mobile > Desktop`, T`Il 75% del traffico è mobile. Mobile first, sempre.`],
    ["5", T`Locale > Globale`, T`Business locale. Ogni decisione rafforza il segnale locale.`],
    ["6", T`AI Search > Tradizionale`, T`Prepararsi per il futuro. Ottimizzare per ChatGPT, Gemini, Copilot.`],
    ["7", T`Conversione > Traffico`, T`Traffico inutile è inutile. Ogni visita deve portare a un contatto.`],
    ["8", T`Sostenibilità > Quick Fix`, T`Solo tecniche white-hat che durano nel tempo.`],
    ["9", T`Trasparenza > Segretezza`, T`Il cliente vede tutto: report, dati, decisioni, errori.`],
    ["10", T`Innovazione > Status Quo`, T`Esplorare sempre nuove opportunità. Il mercato cambia, noi anticipiamo.`],
  ],
  [400, 2400, 5200]
));

// Footer
children.push(para(run(T`Prompt Orchestratore SEO Completo — Riparazione iPhone Torino — 10 Giugno 2026`, { italics: true, color: palette.light, size: 18 }), {
  alignment: AlignmentType.CENTER, spacing: { before: 400 },
}));

// ===== BUILD =====
const doc = new Document({
  features: { updateFields: true },
  sections: [{
    properties: {
      page: { margin: { top: 1440, bottom: 1440, left: 1440, right: 1440 } },
    },
    headers: {
      default: new Header({
        children: [para(run(T`Prompt Orchestratore SEO — Riparazione iPhone Torino`, { bold: true, color: palette.primary, size: 18 }), { alignment: AlignmentType.CENTER })],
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
