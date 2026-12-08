# Nuovi prezzi – dicembre 2026

**Sito:** riparazioneschermoiphone.torino.it
**Progetto:** `~/projects/iphonetorino` (Laravel, quello con Gemini / Google Cloud Storage)
**Stato:** modifiche approvate, **da applicare** nel progetto del sito pubblicato.

---

## 1. Modifiche da applicare (approvate)

Solo la colonna **Schermo** del listino.

| Modello | Prezzo attuale | Nuovo prezzo | Modifica |
|---|---|---|---|
| iPhone 16 Pro Max | 199 € | **219 €** | +20 € |
| iPhone 16 Pro | 180 € | **190 €** | +10 € |
| iPhone 15 Plus | 160 € | **185 €** | uguale al 15 Pro |

### Regole decise

- **Non abbassare nessun prezzo.** L'iPhone 15 resta a 185 €.
- **Non toccare le batterie.**
- Batteria, fotocamera e porta di ricarica di questi modelli **restano invariate**.

---

## 2. Listino schermo completo dopo le modifiche

Base di partenza: tabella su `/prezzi` del sito pubblicato, letta l'8 dicembre 2026. In **grassetto** i valori che cambiano.

| Modello | Schermo | Batteria | Fotocamera | Porta ricarica |
|---|---|---|---|---|
| iPhone 17 Pro Max | 289 | 89 | 179 | 89 |
| iPhone 17 Pro | 260 | 89 | 169 | 89 |
| iPhone 17 Air | 249 | 89 | 149 | 79 |
| iPhone 17 | 239 | 85 | 139 | 79 |
| iPhone 16 Pro Max | **219** (era 199) | 85 | 159 | 79 |
| iPhone 16 Pro | **190** (era 180) | 85 | 149 | 79 |
| iPhone 16 / 16 Plus | 169 | 80 | 129 | 69 |
| iPhone 16e | 139 | 80 | 119 | 69 |
| iPhone 15 Pro Max | 199 | 80 | 149 | 79 |
| iPhone 15 Pro | 185 | 80 | 139 | 79 |
| iPhone 15 Plus | **185** (era 160) | 80 | 129 | 69 |
| iPhone 15 | 185 | 80 | 129 | 69 |
| iPhone 14 Pro Max | 185 | 80 | 129 | 69 |
| iPhone 14 Pro | 165 | 80 | 119 | 69 |
| iPhone 14 / 14 Plus | 150 | 80 | 119 | 69 |
| iPhone 13 Pro Max | 179 | 75 | 109 | 69 |
| iPhone 13 Pro | 169 | 75 | 125 | 69 |
| iPhone 13 / 13 Mini | 159 | 70 | 99 | 69 |
| iPhone 12 Pro Max | 149 | 75 | 99 | 69 |
| iPhone 12 Pro | 139 | 75 | 89 | 69 |
| iPhone 12 / 12 Mini | 139 | 60 | 89 | 69 |
| iPhone 11 Pro Max | 129 | 60 | 89 | 69 |
| iPhone 11 / 11 Pro | 119 | 60 | 79 | 69 |

### Cosa sistemano le modifiche

- ✅ Il 16 Pro (190) torna sopra il 15 Pro (185). Prima costava meno: 180 contro 185.
- ✅ Il 16 Pro Max (219) torna sopra il 15 Pro Max (199). Prima costavano uguale.
- ✅ Il 15 Plus non costa più meno del 15 base. Prima era 160 contro 185.
- ✅ Il salto tra 16 Pro Max e 17 Pro Max scende da +90 € a +70 €.

---

## 3. Dove aggiornare i prezzi (checklist)

Il prezzo può comparire in più punti. Prima di modificare, cerca i valori attuali:

```bash
# dal root del progetto
grep -rnE "\b(199|180|160)\b" --include=*.php --include=*.blade.php --include=*.json --include=*.md \
  app resources database config routes | grep -iE "16 ?pro|15 ?plus|prezz|price|schermo|display"
```

- [ ] Listino `/prezzi`: tabella "Modello iPhone | Schermo | Batteria | Fotocamera | Porta Ricarica"
- [ ] Pagine modello: `/iphone-15`, `/riparazione-iphone-16-torino` e simili
- [ ] Pagine "quanto costa": `/quanto-costa/riparare-un-iphone-15` e simili. Controlla il 16, se la pagina esiste.
- [ ] Menu e header: riquadri "da €…" (oggi 16 Pro Max "da €149" nella sezione Vetro Posteriore, che **non** va toccata)
- [ ] Dati strutturati JSON-LD (`Offer`, `price`, `priceSpecification`) e FAQ con prezzi nel testo
- [ ] Seeder o database: se i prezzi stanno in tabella, aggiorna il seeder **e** il DB di produzione
- [ ] Testi SEO e meta description che citano i prezzi
- [ ] Contenuti generati da Gemini o file in cache, se il listino viene salvato o generato

### Dopo il deploy

```bash
php artisan config:clear && php artisan config:cache
php artisan route:clear && php artisan route:cache
php artisan view:clear && php artisan view:cache
php artisan cache:clear   # se i prezzi passano dalla cache
```

Poi controlla su `https://riparazioneschermoiphone.torino.it/prezzi` che:
- 16 Pro Max = **€219**
- 16 Pro = **€190**
- 15 Plus = **€185**

Controlla anche le pagine modello e le pagine "quanto costa" di 15 e 16.

---

## 4. Testo pronto per la sessione Claude sul Mac

> Nel listino prezzi del sito, colonna Schermo: iPhone 16 Pro Max da 199 a **219 €**, iPhone 16 Pro da 180 a **190 €**, iPhone 15 Plus da 160 a **185 €** (come il 15 Pro). Non abbassare nessun altro prezzo e non toccare le batterie. Aggiorna tutti i punti in cui compaiono questi prezzi (listino `/prezzi`, pagine modello, pagine "quanto costa", menu, dati strutturati JSON-LD, seeder/DB). Mostrami il diff prima di pubblicare.

---

## 5. Incoerenze rimaste (NON approvate, da valutare)

Le ho notate nell'analisi del listino pubblicato. **Non vanno applicate** senza una decisione esplicita.

| Problema | Dettaglio |
|---|---|
| Serie 15 tutta allo stesso prezzo | 15, 15 Plus e 15 Pro tutti a 185 €; anche il 14 Pro Max è a 185 € |
| 13 Pro Max vicino al 14 Pro Max | 13 Pro Max 179 € contro 14 Pro 165 € e 14 Pro Max 185 € |
| 12 Pro uguale al 12 | entrambi a 139 € di schermo |
| Fotocamera 13 Pro invertita | 13 Pro 125 € > 13 Pro Max 109 € |
| Batteria serie 12 | 12 Pro 75 € e 12 / 12 Mini 60 € (batterie: decisione dell'utente di non toccarle) |
| Ordine righe | "12 / 12 Mini" compare prima di "12 Pro" |

---

## 6. Storico: cosa è stato fatto nel repo sbagliato

Per errore le prime modifiche sono finite nel repository GitHub **`m-tech-29/iphonetorino`**. È un altro progetto Laravel, pensato per iphonetorino.com, e **non** è il sito pubblicato. Su quel `main` sono stati pubblicati 7 commit, che toccano solo `app/Data/ServicesData.php` e `app/Data/ModelsData.php`:

| Commit | Modifica |
|---|---|
| `0a93e9b` | display 14 Pro 149 → 180 |
| `436876c` | display 14 Pro Max 169 → 204 |
| `1406028` | serie 15/16 +20,8%, aggiunto 16 Plus 194 |
| `4917c79` | display 14 base 129 → 156 |
| `12c6457` | aggiunti 15 Plus 182 e 14 Plus 170 |
| `feef99f` | serie 11–13 +20,8%, aggiunti 13 mini, 12 mini, XR, SE; pagine modello allineate; batteria 13 a 62 |
| `668958f` | batteria serie 13 riportata ai valori originali |

- **Non vanno riportati** sul sito pubblicato: lì i prezzi di partenza erano diversi (es. 14 Pro a 165 €, non 149 €).
- **Ancora da decidere:** lasciarli o annullarli su `m-tech-29/iphonetorino`.
- **Nota:** iphonetorino.com punta al server 46.105.28.162, ma usa il certificato SSL di `italy-ai.it`. I browser mostrano un avviso di sicurezza. Per risolvere, installa un certificato Let's Encrypt in Plesk, se quel dominio si usa ancora.
