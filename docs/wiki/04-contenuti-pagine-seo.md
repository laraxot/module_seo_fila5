# wiki/04-contenuti-pagine-seo.md - wiki canonical Seo (BMAD + second brain)

14 sorgenti consolidate lossless 2026-12-29: contenuti integrali sotto heading con path originale; duplicati esatti sha256 citati senza ripetere il corpo. Backup bundle+tar fuori repo sul server Ploi.

## root-code-workspace-files/_seo.code-workspace

<!-- source: root-code-workspace-files/_seo.code-workspace -->

{
	"folders": [
		{
			"path": "."
		}
	],
	"settings": {
		"editor.formatOnSave": true,
		"php-cs-fixer.onsave": true,
		"php-cs-fixer.formatHtml": true,
		//"php-cs-fixer.config": "/var/.php_cs",
		"//vscode-php-cs-fixer.config": "/var/.php_cs",
		//"php-cs-fixer.configFile": "/var/.php_cs",
		"php-cs-fixer.executable": "php-cs-fixer",
		//"php-cs-fixer.executablePath": "/var/php-cs-fixer.phar",
		//"php-cs-fixer.executablePathWindows": "/var/php-cs-fixer.phar",
		"php-cs-fixer.executablePath":"",
		"php-cs-fixer.executablePathWindows": "php-cs-fixer.bat",
		"vscode-php-cs-fixer.allowRisky": true,
		"phpmd.enabled": false,
		"phpmd.validate.rulesets": "cleancode,codesize,controversial,design,naming,unusedcode",
		"phpmd.SuppressWarnings":true,
		"phpmd.verbose": false,
		"php-cs-fixer.allowRisky": true,
		"editor.defaultFormatter": "junstyle.php-cs-fixer",
		"[php]": {
			"editor.defaultFormatter": "junstyle.php-cs-fixer"
		},
		"editor.tokenColorCustomizations": {
			"semanticHighlighting": true
		},
		"vscode-php-cs-fixer.useCache": true,
		"git.ignoreLimitWarning": true,
		"files.eol": "\n",
		"editor.wordWrap": "wordWrapColumn",
		"editor.wordWrapColumn": 120,
		"git.autofetch": "all"
	}
}

## seo-head-research-laravel-head-schema-org.md

<!-- source: seo-head-research-laravel-head-schema-org.md -->

---
title: "Ricerca: laravel/head, SEO 2026 e schema.org per il head"
type: research
module: Seo
status: active
created: 2026-10-30
updated: 2026-10-30
tags: [seo, laravel-head, schema-org, hreflang, canonical, open-graph, robots, sitemap, core-web-vitals]
related:
  - ../../../../docs/stories/seo-head-maximum-schema-org-hreflang.story.md
  - stories/seo-site-defaults-hreflang-schema.story.md
  - ../../Cms/docs/seo-head-architecture.md
---

# Ricerca: laravel/head, SEO 2026 e schema.org

Secondo parere indipendente per il componente `<x-cms::head>` (Cms) e per la politica e i dati del `<head>` (Seo),
nato dall'hub `docs/stories/seo-head-maximum-schema-org-hreflang.story.md`. Letto dal sorgente di `laravel/head` v0.2.2 e dalle pagine ufficiali
indicate; [Inference] segna una deduzione. Non sostituisce l'hub: ne corregge alcune ipotesi (vedi «Correzioni al piano»).

## 1. Cosa fa davvero `laravel/head` 0.2.2

- `@head` rende `app('head')->renderForView()`. L'ordine dei tag e' fisso: title, description, canonical, robots, Open Graph, Twitter, paginazione,
  alternate (hreflang), feed, performance (preload/preconnect), meta (viewport, theme-color), link generici (icon, manifest), schema.
- Strati di precedenza: defaults, gruppo di rotte, rotta, runtime, errore. `Head::flush()` azzera tutto.
- Metodi utili: `title(exact:, prefix:, suffix:)`, `description()`, `canonical(url, forceHttps, trailingSlash)`, `alternates([...])`,
  `og(...)`, `ogImage(url, alt, width, height)`, `twitter(...)`, `robots(...)`, `hiddenFromRobots()`, `preload*`, `preconnect`, `themeColor`,
  `favicon`, `appleTouchIcon`, `manifest`, `schema(...)`. Macro di rotta `withHead(...)`.
- Schema: factory per article, blogPosting, event, product, offer, brand, breadcrumbs, faq, organization, person, webPage, webSite; un nome
  sconosciuto (`Schema::localBusiness()`, `service()`, `aboutPage()`, `contactPage()`) crea un oggetto generico con `@type` in StudlyCase.
- **Non copre:** `<meta charset>` (si scrive a mano prima di `@head`), `og:locale:alternate` ripetuto, sitemap, robots.txt, controlli di reciprocita'
  hreflang, `@graph`, helper per `PostalAddress`/`ImageObject`/`sameAs`, lunghezza di title e description.

### Limiti verificati sul sorgente

1. **`@graph` rifiutato fuori produzione.** Il validatore pretende `@context` uguale a `https://schema.org`, un `@type` alla radice e nessun valore
   `null` o stringa vuota a qualsiasi livello; un array `{"@context","@graph"}` non ha `@type` e lancia `InvalidSchema` (in produzione logga e rende).
   Due vie: un nodo radice `WebPage` con `isPartOf`, `publisher`, `breadcrumb` annidati e `@id` stabili, oppure un builder custom registrato con `Head::extend()`.
2. **`og:locale:alternate` ripetuto non si puo' fare con `meta()`:** i meta sono deduplicati per attributo, chiave e media, quindi resta l'ultimo.
   Serve un builder custom o tag scritti a mano.
3. **`canonical()` forza `https` per default** mentre `og(url:)`, `ogImage` e `alternates` non vengono normalizzati: da qui il canonical `https` e `og:url` `http`
   misurati sul sito. Costruire un'unica origine e derivare tutto da li'. L'host del canonical viene dalla richiesta: con l'indirizzo di sviluppo uscirebbe quello.
4. **Deduplica degli schema:** gli array sono chiavati per hash del contenuto, gli oggetti per identita' dell'istanza (due oggetti uguali escono due volte).
5. **Ordine:** viewport e theme-color escono dopo Open Graph e Twitter. Per un ordine corretto tenere `charset` e `viewport` letterali prima del componente.
6. **Folio** ha una sola rotta di fallback: `withHead()` per pagina non e' applicabile; chiamare `Head::...` nella pagina o nel componente prima del render.
7. **Escape corretto:** il JSON-LD usa `JSON_HEX_TAG|AMP|APOS|QUOT`, quindi `</script>` esce come `</script>`. Titolo e attributi passano da `e()`.
8. `->id('x')` non e' garantito scrivere `@id` (usare `set('@id', ...)`); `Organization::logo()` accetta una stringa (per un `ImageObject` usare `set('logo', [...])`).
   [Inference] punto 8 non riprovato con una chiamata reale.
9. Un valore meta pari a una chiave di traduzione grezza (`metatag.author`) passa: il pacchetto non lo riconosce. Omettere il tag se il valore e' vuoto o uguale alla chiave.

## 2. Buone pratiche per questo sito

| Tema | Regola | Fonte |
|---|---|---|
| Title | Unico per pagina, brand una sola volta, nessun limite ufficiale di caratteri (troncato per larghezza). 50-60 e' convenzione, non regola. | https://developers.google.com/search/docs/appearance/title-link |
| Description | Nessun limite ufficiale; descrizioni identiche su tutte le pagine non aiutano. Quella attuale e' il segnaposto del pannello admin. | https://developers.google.com/search/docs/appearance/snippet |
| Canonical | Assoluto, `https`, uno solo, nell'`<head>`, autoreferenziale; mai verso redirect, 404 o `noindex`; un canonical con `hreflang` o `lang` e' ignorato. | https://developers.google.com/search/docs/crawling-indexing/consolidate-duplicate-urls |
| hreflang | Ogni versione elenca se stessa e tutte le altre (se non e' reciproco e' ignorato); URL assoluti; ISO 639-1 piu' regione opzionale; `x-default` solo per selettore lingua o home. Il canonical di ogni lingua punta a se stessa. | https://developers.google.com/search/docs/specialty/international/localized-versions |
| Lingua | Niente redirect automatico per `Accept-Language` o IP; link visibili alle altre lingue. | https://developers.google.com/search/docs/specialty/international/managing-multi-regional-sites |
| `og:locale` | Forma `ll_CC` (`it_IT`, `de_DE`, `es_ES`, `en_GB`); `og:locale:alternate` ripetibile. Obbligatori `og:title`, `og:type`, `og:image`, `og:url`. | https://ogp.me/ |
| Immagine social | Almeno 1200x630 (circa 1,91:1), `og:image:width/height` e `alt`. Oggi `/images/logo.png` risponde 404. | https://developers.facebook.com/docs/sharing/webmasters/images/ |
| Robots | Login, registrazione, reset e profilo: `noindex` nella pagina (che deve restare scansionabile). `Disallow` non toglie dall'indice. `noarchive` e' ignorato da Google. | https://developers.google.com/search/docs/crawling-indexing/robots-meta-tag |
| robots.txt | Alla radice dell'host, UTF-8, `Sitemap:` assoluto, non bloccare CSS e JS. | https://developers.google.com/search/docs/crawling-indexing/robots/create-robots-txt |
| Sitemap | Max 50.000 URL o 50 MB, solo URL canonici, `priority` e `changefreq` ignorati, `lastmod` solo se affidabile; hreflang nella sitemap equivale a quello nell'head, ma le due fonti non devono divergere. | https://developers.google.com/search/docs/crawling-indexing/sitemaps/build-sitemap |
| Favicon | `<link rel="icon">` nell'head della home, quadrata, file scansionabile. Manifest e `theme-color` non sono trattati da Google. | https://developers.google.com/search/docs/appearance/favicon-in-search |
| Core Web Vitals | LCP <= 2,5 s al 75o percentile; risorsa LCP nell'HTML iniziale con `fetchpriority="high"`, mai lazy-load; preload dei font con `crossorigin`; niente script sincroni nell'head. | https://web.dev/articles/optimize-lcp |
| Ordine dell'head | charset e viewport, title, preconnect/preload prioritari, script async, script sincroni, stili, il resto; OG e icone per ultimi. | https://rviscomi.github.io/capo.js/user/rules/ |

[Inference] il CSS del tema arriva da `@vite` a fine `<body>`: spostarlo nell'head e' un guadagno di rendering da misurare con Lighthouse prima di dichiararlo.

## 3. schema.org: cosa usare e cosa no

Regole di Google: preferire JSON-LD, marcare solo contenuto visibile e veritiero, mai recensioni o valutazioni inventate
(https://developers.google.com/search/docs/appearance/structured-data/sd-policies). Il campo che il CMS non ha si omette.

- **Organization** (https://developers.google.com/search/docs/appearance/structured-data/organization): nessuna proprieta' obbligatoria; raccomandate `name`,
  `legalName`, `url`, `logo` (almeno 112x112, scansionabile), `address`, `telephone`, `email`, `contactPoint`, `sameAs`, `vatID`. Il logo oggi non esiste (404):
  omettere finche' non c'e' un file vero. I `sameAs` dai campi social del tenant, solo se non vuoti.
- **LocalBusiness** (https://developers.google.com/search/docs/appearance/structured-data/local-business): obbligatori `name` e `address`; sottotipo piu' specifico.
  Senza un indirizzo pubblico dal tenant resta `Organization`. `ProfessionalService` e' marcato come deprecato su schema.org (https://schema.org/ProfessionalService);
  `Dentist` non va se il sito e' di un fornitore di servizi agli studi: il dentista e' il cliente, non l'organizzazione che pubblica il sito.
- **WebSite** (https://developers.google.com/search/docs/appearance/site-names): `name` e `url`, solo in home, nome coerente con `og:site_name` e title.
  `SearchAction`/sitelinks searchbox e' stato rimosso da Google (29-11-2024): non aggiungerlo (https://developers.google.com/search/docs/appearance/structured-data/sitelinks-searchbox).
- **WebPage, AboutPage, ContactPage, CollectionPage:** nessun rich result, servono a collegare il grafo (`isPartOf`, `about`, `publisher`, `breadcrumb`, `inLanguage`).
- **BreadcrumbList** (https://developers.google.com/search/docs/appearance/structured-data/breadcrumb): almeno 2 `ListItem`, `name` e `position`; non in home; nomi e URL nella lingua della pagina.
- **Service** (https://schema.org/Service): un nodo per servizio realmente elencato, con `provider` che rimanda all'`@id` dell'organizzazione; senza `offers` ne' prezzi.
- **Article/BlogPosting** (https://developers.google.com/search/docs/appearance/structured-data/article): `headline`, `datePublished` e `dateModified` ISO 8601, `author` dal record, `image`.
- **Person:** solo per autori o staff reali e consenzienti; niente email o telefono.
- **FAQPage:** Google indica la fine del rich result FAQ dal 7 maggio 2026 (era gia' limitato a siti governativi e sanitari dal 2023): non aggiungere il markup per ottenere un risultato
  (https://developers.google.com/search/docs/appearance/structured-data/faqpage). Il contenuto FAQ resta HTML visibile.
- **ProfilePage:** valida per Google solo per pagine di creatori, non per profili utente applicativi (https://developers.google.com/search/docs/appearance/structured-data/profile-page);
  quelle pagine vanno in `noindex` e il markup non deve contenere dati personali.
- **Review, aggregateRating:** omessi, nessun dato reale.

### Grafo con `@id` stabili (schema)

```json
{"@context":"https://schema.org","@graph":[
 {"@type":"Organization","@id":"https://HOST/#organization","name":"{dal tenant}","url":"https://HOST/"},
 {"@type":"WebSite","@id":"https://HOST/#website","url":"https://HOST/","name":"{nome sito}","publisher":{"@id":"https://HOST/#organization"}},
 {"@type":"AboutPage","@id":"https://HOST/it/about#webpage","url":"https://HOST/it/about","inLanguage":"it","isPartOf":{"@id":"https://HOST/#website"},"breadcrumb":{"@id":"https://HOST/it/about#breadcrumb"}},
 {"@type":"BreadcrumbList","@id":"https://HOST/it/about#breadcrumb","itemListElement":[{"@type":"ListItem","position":1,"name":"Home","item":"https://HOST/it"},{"@type":"ListItem","position":2,"name":"{titolo}"}]}]}
```

`@graph` e' JSON-LD valido (https://www.w3.org/TR/json-ld11/); che Google lo elabori per i rich result non e' scritto nelle sue pagine: da provare con il Rich Results Test.
Con il validatore del pacchetto vale il limite 1 sopra.

## 4. Correzioni al piano dell'hub

- **D6 prevede `FAQPage` su `/faq`:** il rich result FAQ e' terminato; il markup non porta beneficio e il pacchetto lo valida come qualunque altro. Da togliere dall'AC, o tenerlo come scelta
  consapevole senza aspettative di risultato.
- **D6 prevede un tipo piu' specifico di `Organization`:** `ProfessionalService` e' deprecato e `Dentist` e' sbagliato; `LocalBusiness` solo con indirizzo pubblico dal tenant.
- **D2 evita `flush()`:** confermato dal sorgente (azzera tutti gli strati).
- **Nuovo vincolo:** `og:locale:alternate` e `@graph` richiedono un builder custom (`Head::extend()`), non bastano i metodi del pacchetto.
- **Pagine private nel markup:** i profili utente non devono esporre dati personali in JSON-LD; verificare l'azione che costruisce lo schema di profilo.

## 5. Come verificare senza strumenti a pagamento

- Rich Results Test (https://search.google.com/test/rich-results) e Schema Markup Validator (https://validator.schema.org/); Search Console per l'ispezione URL.
- Da riga di comando, per ogni pagina e lingua: un solo `<head>`, un solo `<title>`; stato 200 senza redirect di canonical e di ogni alternate;
  ogni blocco JSON-LD si decodifica e ogni `@id` referenziato esiste nel grafo; `title`, `description`, `canonical`, `robots` e `og:*` esattamente una volta;
  nessuna chiave `metatag.` grezza; codici hreflang validi, URL assoluti, reciprocita' (scaricare B e verificare che elenchi A).

## 6. Non verificato

Specifiche delle Twitter/X Card (la pagina ufficiale ha risposto 402), regola dei primi 1024 byte per il charset, specifica W3C del manifest, elaborazione di `@graph` da parte di Google
per i rich result, comportamento di `->id()`.

## sitemap-report-management.md

<!-- source: sitemap-report-management.md -->

---
title: "Sitemap - Gestione tramite report Google Search Console"
type: note
tags: [sitemap, seo, google-search-console, documentation]
qmd: "sitemap google search console report gestione invio errori"
status: active
source_of_truth: true
related:
  - sitemap.md
  - ../../Modules/Themes/docs/shared-components/sitemap.md
updated: 2026-10-26
---

# Scopo

Documentare come gestire le Sitemap della proprieta' tramite il **report Sitemap** di Google Search Console. Lo scopo non e' correggere un errore puntuale, ma capire a cosa serve il report (monitoraggio invio, lettura, errori), come interpretare gli stati e come agire in base al risultato.

## Cosa serve il report

- **Informare Google di nuove Sitemap** dopo la generazione o l'aggiornamento.
- **Consultare la cronologia di invio** (data invio, ultima lettura, stato).
- **Visualizzare errori riscontrati da Google** durante l'analisi delle Sitemap inviate, per correggerli e rinviare.

Nota: il report mostra solo le Sitemap inviate tramite il report stesso o l'API Search Console, non quelle rilevate solo tramite `robots.txt` o altri metodi. Se una Sitemap non compare, verificare che non sia confusa tra proprieta' `http` / `https` o `www` / non-`www`.

## Quando serve

- Dopo aver generato una nuova Sitemap XML o indice Sitemap.
- Quando si riceve una notifica di errore di scansione o indicizzazione.
- Periodicamente per verificare lo stato di tutte le Sitemap inviate.

## Stati dello stato ultimo scansione

| Stato | Significato | Azione |
|---|---|---|
| **Riuscita** | Recuperata e letta senza errori. Gli URL saranno messi in coda per la scansione. | Nessuna. Monitorare periodicamente. |
| **Presenta errori** | Recuperata parzialmente ma con errori. Gli URL validi verranno comunque in coda. | Cliccare la Sitemap nel report per espandere gli errori, correggere, rinviare. |
| **Impossibile recuperare** | Google non riesce a recuperare il file Sitemap. | Verificare `robots.txt` (non bloccare la Sitemap), URL esatto, disponibilita' server, azioni manuali non risolte; correggere e rinviare. |

## Informazioni visualizzate per ogni Sitemap

- **URL Sitemap**: URL esatto specificato al momento dell'invio. I reindirizzamenti non vengono seguiti.
- **Tipo**: Sitemap (XML/testo), Indice Sitemap, RSS, Atom, Sconosciuto.
- **Inviata**: data di invio tramite report/API.
- **Ultima lettura**: ultima volta che Google ha recuperato la Sitemap (solo se recuperata).
- **Stato**: Riuscita / Presenta errori / Impossibile recuperare.
- **Pagine rilevate**: numero di URL pagine analizzati dalla Sitemap (duplicati conteggiati una sola volta). Per un indice Sitemap: totale in tutte le secondarie.
- **Video rilevati**: numero URL video analizzati (non garantisce indicizzazione).
- **Visualizza copertura dell'indice**: apre il report di copertura per tutti gli URL della Sitemap.

## Errori di recupero (impossibile recuperare)

- Sitemap bloccata da `robots.txt`: rimuovere la regola che blocca il recupero.
- Azione manuale attiva: risolvere l'azione manuale, poi rinviare.
- URL errato (404): verificare l'URL nel browser; correggere il percorso.
- Altri errori generali: disponibilita' temporanea del server; attendere e verificare se il problema persiste.
- Domanda di scansione bassa: migliorare la qualita' dei contenuti per aumentare la scansione.

## Errori di analisi (Sitemap leggibile ma con errori)

- **URL non accessibili**: l'URL nella Sitemap ha un errore di scansione. Verificare con lo strumento Controllo URL.
- **URL non seguiti**: troppi reindirizzamenti (sostituire con URL finali); URL relativi invece di assoluti (usare `https://www.example.com/page.html` non `mypage.html`); reindirizzamenti di aggiornamento dei metadati o JavaScript.
- **URL non consentito**: URL a un livello superiore o su dominio diverso rispetto alla Sitemap. Verificare coerenza `www` / protocollo.
- **Errore di compressione**: il file compresso (gzip) non si decomprime correttamente. Ricomprimere e caricare di nuovo.
- **Sitemap vuota**: nessun URL presente.
- **Dimensioni file**: non compressa > 50 MB. Dividere in Sitemap piu' piccole e usare un indice Sitemap.
- **Valore attributo / tag non valido**: controllare attributi e tag XML secondo la specifica; correggere errori ortografici.
- **Data non valida**: usare il formato W3C Datetime (`2005-02-21` o `2005-02-21T18:00:15+00:00`).
- **XML non valido**: tag duplicati o mancanti; caratteri non escapati negli URL; dichiarazione XML iniziale mancante.
- **Spazio vuoto iniziale**: l'XML deve iniziare con la dichiarazione XML, non con spazi.
- **Spazio dei nomi non corretto**: `xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"` per Sitemap standard.
- **Formato indice nidificato**: un indice Sitemap non puo' contenere altri indici, solo Sitemap.
- **Numero eccessivo di URL / Sitemap**: max 50.000 URL per Sitemap, max 50.000 Sitemap per indice.
- **Errori video**: URL miniatura mancante o dimensioni errate (160x120 px); titolo video mancante; URL video e player coincidenti; URL contenuto che punta alla pagina di riproduzione.
- **Google News**: max 1000 URL; tag `<publication>` obbligatorio per ogni URL.

## Come inviare / rinviare / eliminare

- **Inviare**: tramite il report Sitemap o l'API Sitemaps di Search Console.
- **Inviare di nuovo**: dopo aver corretto errori, per aggiornare lo stato.
- **Eliminare**: dal report per interrompere il monitoraggio di una Sitemap non piu' valida.

## Note operative per l'architettura del progetto

- Il modulo `Seo` gestisce la generazione programmatica della Sitemap (`BuildSitemapAction`).
- Il tema `Sixteen` (e altri) espone la vista `sitemap.blade.php` e i componenti `blocks/sitemap/`.
- La configurazione `config/sitemap.php` governa le opzioni Guzzle per la scansione (timeout, redirect, cookie).
- Le Sitemap generate devono essere inviate manualmente tramite Search Console (o automatizzate via API) dopo la pubblicazione.
- Non duplicare la documentazione: il riferimento canonico per la componente visiva e' nel tema; questa pagina documenta la gestione via Search Console.

## Controlli periodici

1. Verificare che la Sitemap sia raggiungibile dall'URL dichiarato (senza redirect non seguito).
2. Controllare che `robots.txt` non blocchi il percorso della Sitemap.
3. Controllare che gli URL interni siano assoluti, validi, con encoding corretto.
4. Verificare che il formato XML rispetti lo schema corretto e inizi con `<?xml version="1.0" encoding="UTF-8"?>`.
5. Invare o rinviare tramite il report Search Console dopo ogni aggiornamento significativo.
6. Monitorare se lo stato passa a **Riuscita** e se il conteggio pagine rilevate e' coerente con le pagine pubblicate.

## stories/0001-phpstan-seo-fix.md

<!-- source: stories/0001-phpstan-seo-fix.md -->

---
title: "phpstan Seo fix"
type: note
tags: [documentation]
qmd: "phpstan Seo fix"
issues: []
discussions: []
id: phpstan-Seo-fix
slug: phpstan-Seo
scope: [module:Seo, project:base_workorder_fila5]
status: Done
priority: High
created: 2026-09-06
updated: 2026-09-07
---

## Problema
PHPStan errors in Modules/Seo (4, resurfaced after the 2026-09-06 22:05
phpstan.neon Larastan/Pest-extension regression — owner confirmed config
stays as-is).

## Solution
1. Analyze with phpstan -> 4 `method.nonObject` errors in `tests/TestCase.php`
   on `$this->app['config']->set(...)` (ArrayAccess on the container resolves
   to `mixed` without Larastan).
2. Fix: use the `config()` helper instead of `$this->app['config']` — Laravel's
   own conditional-return-type PHPDoc on the helper resolves to
   `Repository` without needing Larastan.
3. Verify: phpstan 0; phpmd (1 pre-existing non-actionable finding, see
   coverage.md); pest 35/47 passing — 12 pre-existing failures
   (`Target class [config] does not exist`), confirmed via `git stash`
   NOT caused by this fix, unrelated container/testbench issue.
4. Git sync: pending commit+push in this module's own repo.

## stories/0003-phpstan-cleanup-seo.dev.md

<!-- source: stories/0003-phpstan-cleanup-seo.dev.md -->

---
title: "[DEV] PHPStan cleanup — Seo"
type: dev
module: Seo
story: "./0003-phpstan-cleanup-seo.story.md"
status: done
created: 2026-10-06
updated: 2026-10-06
tags: [phpstan, cleanup, bmad, seo]
---

# [DEV] PHPStan cleanup — Seo

## Technical Plan

- Fixture con nome al posto della classe anonima, stessa semantica

## Files to Modify

- `tests/Unit/Filament/Widgets/SocialShareWidgetTest.php`
- `tests/Fixtures/ExposedSocialShareWidget.php` (nuovo)
- `docs/README.md` (write-back)

## Implementation Steps

- [x] Verificato che l'errore non compare su singolo file (sintomo da cache) ma nel run completo
- [x] Creata la fixture, sostituita l'anonima, aggiunto l'import
- [x] PHPStan + `php -l`

## Testing

Test eseguiti: nessuno (Pest non lanciato). Il test mantiene le stesse asserzioni su `links`, `platforms` e `data`.

## Verification

```bash
cd laravel && ./vendor/bin/phpstan analyse Modules/Tenant Modules/Activity Modules/Media Modules/AI Modules/UI Modules/Job Modules/Gdpr Modules/TechPlanner Modules/Seo --memory-limit=-1 --no-progress
php -l <file toccati>

```

Esito: 0 errori sui 9 moduli del gruppo (anche con run completo `./vendor/bin/phpstan analyse` senza argomenti).

## Lessons Learned

- PHPStan non risolve i docblock delle classi anonime in modo stabile: il cache dei name-scope e' indicizzato per file ma il nome della classe anonima contiene un percorso relativo alla radice dell'esecuzione (file singolo, sottoinsieme di moduli, run completo). Esecuzioni con radici diverse lasciano voci inconsistenti e compaiono falsi `missingType.iterableValue`/`missingType.generics` anche con docblock corretti. Fix deterministico: classi **con nome** in `tests/Fixtures/` (convenzione gia' usata nei moduli).
- I due `@var` inline gia' presenti nel test (`$links`, `$platforms`) restano: non segnalati, ma sono asserzioni di tipo non verificate; da sostituire con `Assert::isArray()` in una passata di qualita' dei test.
- Segnalazione NON mia: la cartella `Seo/docs/wiki/README.md` risulta cancellata nel working tree (`git status`), non toccata.

## stories/0003-phpstan-cleanup-seo.story.md

<!-- source: stories/0003-phpstan-cleanup-seo.story.md -->

---
title: "[STORY] PHPStan cleanup — Seo"
type: story
module: Seo
status: done
priority: medium
created: 2026-10-06
updated: 2026-10-06
tags: [phpstan, cleanup, bmad, seo]
---

# [STORY] PHPStan cleanup — Seo

## User Request

«sistema tutte le segnalazioni di phpstan [...] concentrati sullo scopo/funzionalità, non sull'errore; aumenta la qualità del codice; usa enum al posto delle costanti».

Perimetro: segnalazioni PHPStan (level max) del modulo Seo. Errori di partenza: 1 `missingType.iterableValue` in `SocialShareWidgetTest` (classe anonima). Nessuna modifica al codice applicativo.

## Analysis

**Scopo del codice.** `SocialShareWidget` costruisce i link di condivisione (facebook, twitter, linkedin, whatsapp, telegram, copy) e li espone alla vista tramite
`getViewData()` (protetto). Il test lo espone con una sottoclasse anonima `exposeViewData(): array` (docblock `@return array<string, mixed>` corretto).

L'errore non e' nel widget ne' nel docblock: e' il comportamento di PHPStan con le classi anonime (vedi Lessons Learned nella dev story Learned nella dev story). La sottoclasse e' diventata la fixture con nome
`tests/Fixtures/ExposedSocialShareWidget.php` (la cartella `tests/Fixtures` non esisteva nel modulo; autoload-dev `Modules\Seo\Tests\` -> `tests/`).
Le asserzioni del test sono invariate.

## Acceptance Criteria

- [x] Il test del widget non usa classi anonime con tipi iterabili
- [x] Nessuna modifica al codice di produzione
- [x] PHPStan: 0 errori sul modulo Seo (run per path e run completo)

## GitHub (tracciamento)

- Issue: TODO (gh non installato su questa macchina)
- Discussion: TODO

Dev story: [0003-phpstan-cleanup-seo.dev.md](./0003-phpstan-cleanup-seo.dev.md)

## stories/0005-services-to-actions-seo.story.md

<!-- source: stories/0005-services-to-actions-seo.story.md -->

---
title: "[STORY] Services -> Actions nel modulo Seo (MetatagService)"
type: story
status: done
priority: medium
created: 2026-10-08
updated: 2026-10-08
module: Seo
tags: [bmad, services, queueable-actions, no-services-rule, metatag, cleanup]
qmd: "seo MetatagService residuo MetatagFacadeAdapter MergeMetatagDataAction ReplaceMetatagDataAction MetatagManager Data Datas"
related:
  - ../../../../bmad-output/epic-code-standards-services-mixed-const.md
  - ../../../../bashscripts/ai/wiki/rules/no-services-rule.md
---

# Services -> Actions nel modulo Seo

## Richiesta

Ordine permanente (2026-10-08): nessun `app/Services` ne' classe `*Service`; ogni use case e' una Queueable Action con
tutti i chiamanti aggiornati.

## Analisi (lo scopo, non il messaggio)

`Services/MetatagService` (arrivato col merge `40f732e` da `laraxot/dev`, 2026-10-07) accumulava i metatag di una
richiesta: tiene un `MetatagData` in una proprieta' e ogni `setX()` rifonde l'array con `array_merge`. 16 metodi
pubblici, ma in realta' due soli comportamenti: leggere lo stato (`get`), sostituirlo (`set`) o fonderci un
frammento (tutti i `setX`).

Questi comportamenti esistono gia' in forma corretta:

| Metodo del Service | Equivalente esistente |
|---|---|
| `get()` | `Actions/Metatag/GetMetatagDataAction` (stato request-scoped in `Adapters/MetatagState`, singleton nel provider) |
| `set(array)` | `Actions/Metatag/ReplaceMetatagDataAction` |
| `setTitle` ... `setModifiedTime` (14 setter) | `Actions/Metatag/MergeMetatagDataAction` con il frammento `['title' => ...]` |
| facade `Metatag::setX()` | `Adapters/MetatagFacadeAdapter` (docblock: "mantiene la stessa API" del vecchio Service) |

Non serve un'Action per setter: i setter sono sintassi del facade, non use case. Non serve nemmeno un metodo su
`MetatagData`: il merge e' una funzione di stato globale della richiesta, non un valore.

Chiamanti: nessuno nel codice (`rg MetatagService` su Modules, Themes, app, config, resources, anche Blade). L'unico
riferimento era `tests/Unit/Services/MetatagServiceExtendedTest.php`, che ripete riga per riga
`tests/Unit/Adapters/MetatagFacadeAdapterExtendedTest.php` (stessi 8 setter, stesse asserzioni).

Il Service usava inoltre `Modules\Seo\Data\MetatagData`, non il `Datas\MetatagData` (con `MetatagDataContract`) che usano le
Action: una seconda copia dello stato, mai condivisa con il facade.

## Modifiche

- Eliminati (recuperabili da `HEAD` di `Modules/Seo`): `app/Services/MetatagService.php`, `app/Services/MetatagService.php.bak`,
  `app/Services/.gitkeep`, `tests/Unit/Services/MetatagServiceExtendedTest.php`; la directory `app/Services/` non esiste piu'.
- `Adapters/MetatagFacadeAdapter.php`: solo il docblock, non rimanda piu' a una classe che non c'e'.
- Nessuna `const` nel perimetro. Nessun chiamante da aggiornare.

## Verifica

- `rg MetatagService` / `Modules\Seo\Services` su `laravel/Modules`, `Themes`, `app`, `config`, `routes`, `resources`,
  `tests` (esclusi docs/vendor): resta solo la menzione "ex MetatagService" nel docblock dell'adapter.
- Le asserzioni del test eliminato sono gia' in `MetatagFacadeAdapterExtendedTest` e `Feature/MetatagFacadeAdapterTest`.
- PHPStan (`phpstan.neon`, da `laravel/`) su `Modules/Seo/app/Adapters/MetatagFacadeAdapter.php`: `[OK] No errors` (esecuzione unica per i cinque moduli, dettaglio nella story Media).

## Aperto

Il modulo ha tre "stati" per gli stessi metatag, fuori perimetro di questa story:

1. `Adapters/MetatagState` + Actions (quello usato dal facade `Metatag`);
2. `Adapters/MetatagManager` (singleton nel `SeoServiceProvider`, usato solo da `tests/Feature/MetatagServiceTest.php`);
3. due classi `MetatagData` e `SocialShareData`: in `app/Data/` (usate da `MetatagManager`) e in `app/Datas/` (quelle con il Contract).

Candidato al consolidamento: eliminare `MetatagManager` e `app/Data/*`, spostare i test su `MetatagFacadeAdapter`.
Il file `tests/Unit/Services/MetatagServiceExtendedTest.php.old` (non tracciato) e' rimasto: non e' mio.

## stories/0006-fo-audit-seo-path-aliases-fixcity.story.md

<!-- source: stories/0006-fo-audit-seo-path-aliases-fixcity.story.md -->

---
title: "FO-AUDIT - Alias Seo tenant Fixcity: bersagli canonici inesistenti"
type: story
status: done
updated: 2026-11-13
tags: [seo, alias, redirect, 301, front-office, audit, bmad, fixcity]
qmd: "seo path_aliases RedirectToCanonicalPath alias 301 contatti contacts cookie cookies chi-siamo domande-frequenti cookie-policy tenant config seo.php"
related:
  - ../adr/0003-sitemap-built-in-seo-fed-by-tagged-sources.md
  - ../../Fixcity/docs/front-office-production-audit.md
---

# FO-AUDIT - Alias Seo tenant Fixcity: bersagli canonici inesistenti

Issue: https://github.com/laraxot/base_fixcity_fila5/issues (audit front-office produzione)
Discussion: https://github.com/laraxot/base_fixcity_fila5/discussions

## Problema misurato

`SeoConfigData::$path_aliases` contiene i default del modulo (pensati per siti «comune»)
che non corrispondono alle pagine CMS di Fixcity. `RedirectToCanonicalPath` (middleware
globale) risponde 301 verso bersagli che non esistono:

| Alias | Redirect osservato | Destino reale | Esito |
|---|---|---|---|
| `/it/contatti` | 301 → `/it/contacts` | nessuna pagina `contacts` | **404** |
| `/it/cookie` | 301 → `/it/cookies` | pagina canonica è `cookie-policy` | **404** |
| `/it/about` | 301 → `/it/chi-siamo` | nessuna pagina `chi-siamo` | **404** |
| `/it/faqs` | 301 → `/it/faq` → 301 → `/it/domande-frequenti` | canonica `domande-frequenti` | 200 ma catena a 2 hop |
| `/it/home` | 301 → `/it` | home | 200 OK |

Errore duplice: un alias che punta a un 404 è peggio di nessun alias (soft-404 travestito
da redirect). E `faqs`→`faq` crea una catena perché `faq` a sua volta è un alias verso
`domande-frequenti`.

## Decisione

Il meccanismo previsto per override per-tenant è `config/{tenant}/seo.php`
(`MakesFromTenantConfig` → `GetTenantFilePathAction` → `config/local/fixcity/seo.php`,
`config/eu/fixcity/seo.php` per produzione). Si crea il file invece di toccare i
default del Data, che restano validi per gli altri tenant.

Alias Fixcity (solo bersagli che esistono davvero nel CMS):

- `cookie`, `cookies` → `cookie-policy`
- `faq`, `faqs` → `domande-frequenti`
- `home` → `` (home)
- `contatti`, `contacts`, `about`, `chi-siamo` → rimossi: nessuna pagina canonica
  esiste; l'URL risponde 404 diretto invece di redirect verso 404.

Nota: se in futuro si crea una pagina contatti/chi-siamo, si riaggiungono gli alias
 dalla SettingPage di Seo (Filament, solo super-admin).

## File

- `config/local/fixcity/seo.php` (nuovo)
- `config/eu/fixcity` è symlink a `../local/fixcity/`: lo stesso file copre anche il
  tenant di produzione fixcity.eu, nessun file separato necessario.

## Verifica

- `SeoConfigData::make()->pathAliases()` restituisce la mappa attesa.
- curl: `/it/contatti`, `/it/about`, `/it/cookie`, `/it/faqs`, `/it/home` → 301 a
  destinazioni 200; `/it/contacts`, `/it/chi-siamo` → 404 diretto.

## Non verificato / follow-up

- La pagina «contatti» non esiste nel CMS: il footer mostra i recapiti inline.
  Se serve una pagina contatti pubblica, è un lavoro di contenuto a parte.

## stories/dcp-273-sitemap-con-le-pagine-di-dettaglio-di-blog-ed-eventi.story.md

<!-- source: stories/dcp-273-sitemap-con-le-pagine-di-dettaglio-di-blog-ed-eventi.story.md -->

---
title: "DCP-273 - La sitemap include le pagine di dettaglio di blog, eventi e segnalazioni"
type: story
status: done
updated: 2026-10-26
tags: [docs, seo, sitemap, blog, events, tickets, folio, search-console, bmad, ponytail]
qmd: "dcp 273 sitemap.xml articoli blog eventi segnalazioni tickets dettaglio Article content_type SitemapPathsContract tag folio container0 slug0 soft-404 view template"
related:
  - ../../../Fixcity/docs/stories/dcp-272-sitemap-coerente-con-robots-e-senza-redirect.story.md
  - ../bmad/architecture-sitemap-ownership.md
---

# DCP-273 - La sitemap include le pagine di dettaglio di blog, eventi e segnalazioni

**Stato:** done per il perimetro sotto; restano i punti elencati in «Non verificato» e «Segnalazioni fuori perimetro».

Richieste dell'utente (2026-10-26):

1. «nella sitemap.xml manca http://192.168.1.40:8001/it/blog/una-segnalazione-utile-inizia-da-tre-informazioni, percio' devi migliorare,
   capire la fonte del tuo errore, correggerla, capire come non fare mai piu' errori simili».
2. «il percorso folio per il post del blog e' e deve essere `laravel/Themes/Sixteen/resources/views/pages/[container0]/[slug0]/index.blade.php`,
   cerca di capire il perche', il senso».
3. «nel sitemap.xml mancano anche i ticket come per esempio manca http://192.168.1.40:8000/it/tickets/35 e la sua blade per folio e', e deve essere
   `[container0]/[slug0]/index.blade.php`».

## Fatti misurati prima di toccare il codice

- L'URL esiste: risponde 200 in it, en, de, es (stesso slug, lo slug di `Article` non e' traducibile).
- La sitemap viva (porta 8001) aveva 72 URL; del blog c'erano `/it/blog` e `/it/blog/view`, nessun articolo.
- Nel DB di sviluppo: 10 post e 5 eventi tutti pubblicati (15 x 4 lingue = 60 URL mancanti); 11 segnalazioni pubbliche su 18.
- **Le pagine di dettaglio le serve una sola pagina Folio**, `Themes/Sixteen/resources/views/pages/[container0]/[slug0]/index.blade.php`
  (route name `container0.view`). Per `blog` ed `events` chiama `Cms\ResolvePageAction`, che chiede al `Blog\ThemeComposer`
  `findPublishedPostBySlug` / `findPublishedEventBySlug`. Per `tickets` con slug numerico usa `$specialPage = 'ticket-detail'` e
  `Fixcity\BuildPublicTicketDetailAction` (404 se non visibile).
- Le pagine `Modules/Blog/resources/views/pages/blog/[slug].blade.php` e `events/[slug].blade.php` (route name `blog.show`, `events.show`)
  sono **oscurate** dal tema e non vanno cancellate: `route('events.show', ...)` e' usata da due template del tema
  (`pages/comune/homepage.blade.php:111`, `templates/home.blade.php:158`).
- `services` non ha modello ne' record (solo il template `services/view`); `profile` e' una pagina personale e resta fuori.

## Causa

1. **La sola fonte della sitemap era la tabella `pages` del CMS.** I contenuti con URL proprio (articoli, eventi, segnalazioni) stanno in altre
   tabelle e non venivano mai letti.
2. **Ho misurato la precisione e mai la copertura.** In DCP-272 ho verificato che ogni URL in sitemap fosse buono (non bloccato da robots, non
   reindirizzato), non che ogni URL indicizzabile del sito fosse in sitemap. La verifica mancante: partire dalle liste del sito (`/it/blog`,
   `/it/events`), raccogliere i link di dettaglio e controllare che stiano tutti nella sitemap. Ora e' un test permanente.
3. **Le pagine `*.view` sono template, non contenuti.** `blog.view`, `events.view`, `services.view` stavano in sitemap come `/it/blog/view`.
4. **Ho escluso `/tickets/{id}` come «dati personali» senza leggere `BuildPublicTicketDetailAction` ne' DCP-148.** La pagina e' pubblica per
   scelta (come l'elenco, DCP-104). Un'ipotesi non verificata e' diventata una decisione: e' lo stesso difetto del punto 2 (assunzione al posto
   di una misura), ripetuto sulla fonte successiva.
5. **Avevo letto il percorso Folio dei contenuti dal posto sbagliato.** Il rendering di dettaglio non sta nei moduli: sta in un'unica pagina del
   tema. Prima di dire «questa pagina non esiste / non e' servita» si risolve l'URL con la rotta reale (`php artisan route:list`, o una richiesta
   HTTP), non leggendo le cartelle `pages` dei moduli.

## Decisioni

- **Seo non importa Blog ne' Fixcity.** Il proprietario di un codice lo decide il dominio e chi dichiara la dipendenza, non la posizione del file.
  Seo definisce `Modules\Seo\Contracts\SitemapPathsContract` (`TAG = 'seo.sitemap.paths'`, `execute(): list<string>` con percorsi senza lingua).
  Il modulo proprietario registra la sua fonte nel `register()` del proprio provider con
  `$this->app->tag([Fonte::class], SitemapPathsContract::TAG)`; `BuildSitemapAction` legge `app()->tagged(...)`. La dipendenza va
  proprietario -> Seo e il grafo resta senza cicli.
- **Perche' i tag e non la config.** La config di modulo si carica come `Config::set('seo.config', ...)` senza override per tenant: una lista di
  classi li' sarebbe un secondo posto da tenere allineato. Il tag e' dichiarato dove sta la fonte.
- `Blog\Actions\Article\ListPublishedArticlePathsAction` usa le stesse query di `findPublished*BySlug` (ora condivise in
  `ThemeArticleQueries::publishedPostsQuery()` / `publishedEventsQuery()`), cosi' un URL e' in sitemap se e solo se la sua pagina risponde con
  quel contenuto. SQL invariato.
- `Fixcity\Actions\Ticket\ListPublicTicketPathsAction` parte da `BuildPublicTicketsQueryAction::execute(includeOwnTickets: false)`:
  l'insieme e' quello visibile a un anonimo anche quando la sitemap la genera un utente loggato (il futuro pulsante del back office).
- Le pagine CMS il cui slug finisce in `.view` non vanno in sitemap.
- Niente `lastmod` (come in DCP-272).
- Il test Fixcity ora transa anche la connessione `blog` (prima gli articoli di prova restavano nel DB: `articles.title` e' unico).

## Verifica

Output reali del 2026-10-26, DB di prova (`bashscripts/tools/pest-scratch-db.sh`), mai il DB di sviluppo:

- `SeoLinksTest` + `TicketPublicDetailPageTest`: **33 passed (419 assertions)**, wrapper con exit 0.
- Test nuovi in `SeoLinksTest` (7): elenca post, eventi e segnalazioni in 4 lingue; ogni link di dettaglio mostrato da `/it/blog` e
  `/it/events` e' in sitemap (guardia di copertura); mai post programmati, bozze, template, segnalazioni non pubbliche (nemmeno se la
  sitemap la genera il proprietario); ogni URL di dettaglio in sitemap risponde 200 e mostra il titolo.
- **Sito vivo, 2026-10-26** (`curl http://192.168.1.40:8000|8001/sitemap.xml`, entrambe 200, 102433 byte): **164 URL** (41 percorsi x 4 lingue; erano 72).
  Contiene `/it/tickets/35` (nel DB di sviluppo e' `resolved`, con posizione: uno degli 11 pubblici, id 29..39) e
  `/it/blog/una-segnalazione-utile-inizia-da-tre-informazioni`; non contiene piu' `/blog/view`. Sono i due esempi dell'utente.
- Guardia di proprieta' `Modules/Seo/tests/Unit/Architecture/SitemapOwnershipTest.php` (2 test): `Spatie\Sitemap` e `BuildSitemapAction` esistono solo in
  `Modules/Seo`; Seo importa solo i moduli Seo, Xot e Cms (misurato). **Prova inversa:** con un file `class BuildSitemapAction` messo per pochi
  secondi in `Modules/Blog/app` il test e' diventato rosso (`1 failed, 1 passed`) nominando quel file; tolto il file, `2 passed`.
- Lo strumento di prova aveva un difetto che la prova inversa ha mostrato: `bashscripts/tools/pest-scratch-db.sh` con `PEST_OUT=` usciva con 0
  anche con un test rosso (l'ultimo comando era il `grep`). Corretto: ora restituisce l'exit di Pest, misurato rosso = 1 e verde = 0.
- PHPStan (config unica `laravel/phpstan.neon`) sui 6 file di produzione e sui test: **0 errori**, exit 0. Nessun `@phpstan-ignore`, nessun
  cast per silenziare: `sitemapPathOf()` restringe il tipo con `is_string`.

## Non verificato

- Produzione gira sullo stato committato: gli effetti arrivano solo dopo commit, push e deploy. Non misurata.
- Search Console: il server MCP `gsc` non e' connesso, quindi nulla e' stato inviato a Google.
- La scrittura di `public_html/sitemap.xml` e il pulsante del back office sono del lavoro in corso della sessione parallela (widget Seo).

## Segnalazioni fuori perimetro (non corrette qui, da decidere)

1. **Soft-404 sui contenuti inesistenti.** `/it/blog/slug-che-non-esiste` risponde 200 con il titolo «Novita'» perche' la pagina Folio del tema
   ripiega sul template CMS `blog.view`. Vale anche per `/events/...`. Per un motore di ricerca e' una pagina vuota con codice 200. La correzione
   tocca `Cms\ResolvePageAction` e la pagina Folio del tema (file condivisi): proposta come story a parte.
2. **10 test Blog gia' rossi.** `Tests\Feature\Modules\Blog\BlogFrontOfficeNovitaTest` e `BlogFrontOfficeEventsTest` falliscono con
   `Duplicate entry '' for key 'PRIMARY'` in `DemoContentSeeder.php:28` (`Category::firstOrCreate`): la tabella `categories` ha `id`
   `varchar(191)` senza default e il modello inserisce senza `id`, quindi la seconda categoria collide. Lo stack non passa da nessun file toccato
   da questa story (git status del repo Blog: solo i miei 3 file). Causa probabile: il modulo Blog e il modulo Fixcity definiscono due forme
   diverse di `categories` (Blog: `id()` + `title`; reale: chiave stringa + `name`). Da risolvere con una decisione sul proprietario della tabella.
3. `BuildSitemapAction` ha ancora `NOT_INDEXABLE` con slug di Fixcity nel codice di Seo e costruisce gli URL dall'host della richiesta invece
   che da `config('app.url')`: entrambi sono prerequisiti del file statico, sul lavoro della sessione parallela.

## stories/dcp-274-sitemap-completeness-verification.story.md

<!-- source: stories/dcp-274-sitemap-completeness-verification.story.md -->

---
id: dcp-274
title: "DCP-274: verifica copertura completa sitemap.xml (ticket + blog + eventi)"
type: story
epic: dc-parity-v2
status: ready
priority: P1
owner: module:Seo
module: Seo
created: 2026-10-26
updated: 2026-11-01
qmd: "verifica sitemap copertura completa ticket blog eventi folio generico dcp-166 dcp-273"
related: [dcp-166, dcp-273, dcp-272]
---

# DCP-274: Verifica copertura completa sitemap.xml

## Contesto
`dcp-166` ha implementato `sitemap.xml`, `canonical`, `hreflang`. `dcp-273` ha definito il contratto `SitemapPathsContract` per i dettagli (blog, eventi, ticket). Questo task verifica che **tutto** sia incluso nella pratica.

## Storia utente
Come motore di ricerca, voglio trovare in `sitemap.xml` **tutte** le pagine pubbliche (CMS, blog, eventi, ticket) così da indicizzarle correttamente.

## Criteri di accettazione
- [ ] `curl /sitemap.xml` → 200, XML valido
- [ ] Contiene almeno una URL `tickets/{id}` (es. `/it/tickets/35` se pubblico)
- [ ] Contiene almeno una URL `blog/{slug}` e `events/{slug}` (se articoli/eventi pubblicati)
- [ ] `robots.txt` cita `Sitemap: https://.../sitemap.xml` (DCP-155)
- [ ] `lg-design-scan.py` → 0 errori per sitemap, canonical, hreflang

## Verifica data-level (se fallisce AC sopra)
1. `php artisan tinker`:
   ```php
   $t = Ticket::find(35); echo $t->location ? 'ok' : 'NULL'; echo $t->status->value;
   ```
   Se `location` NULL o `status` non in `canViewByAll()` → ticket non pubblico, corretto che non sia in sitemap.
2. `ThemeArticleQueries::publishedPostSlugs()` → vuoto? Allora nessun post pubblicato, corretto.
3. `app()->tagged('seo.sitemap.paths')` include `ListPublicTicketPathsAction` e `ListPublishedArticlePathsAction`?

## Test esistenti
`Modules/Fixcity/tests/Feature/Pages/SeoLinksTest.php`:
- `test_sitemap_contains_public_ticket_details` (line 177)
- `test_sitemap_contains_blog_and_event_details` (line 260)
- `test_sitemap_urls_respond_200_with_content` (line 290)

## Note implementazione
Nessun nuovo codice. Solo verifica dati e conferma test verdi. Se dati non pubblici, creare contenuto di test o accettare che sitemap sia corretta per il dataset corrente.

## Cause e correzioni nel modulo (indipendenti dal sito)

Verificate su un'installazione dove `/sitemap.xml` rispondeva 404. Le misure del singolo sito (numero di URL, alias, pagine del tema) stanno nei docs del progetto che lo ospita, non qui: questo modulo e' condiviso.

- `SeoServiceProvider` e `Seo\Providers\RouteServiceProvider` devono definire `$module_dir` e `$module_ns`: senza, `XotBaseServiceProvider` registra il `RouteServiceProvider` di Xot e le `routes/web.php` di Seo non si caricano mai.
- `routes/web.php` registra `GET /sitemap.xml` (`seo.sitemap`) e `GET /robots.txt` (`seo.robots`) con la sintassi `[Classe::class, '__invoke']`: la sola classe, dentro il gruppo con `namespace()` del provider, viene prefissata e lancia «Invalid route action».
- `Actions/Robots/BuildRobotsTxtAction` chiude in ogni lingua i segmenti riservati e `/admin`, e scrive la riga `Sitemap:`. `PRIVATE_SEGMENTS` deve restare un sottoinsieme di `Cms\Actions\Head\ResolveRobotsPolicyAction::HIDDEN_SEGMENTS` (lo verifica `RobotsSegmentsMatchHeadPolicyTest`). `BuildRobotsTxtActionTest` e' scritto ma non eseguito: usa il TestCase di Seo, che richiede un database.
- `BuildSitemapAction` elenca per ogni pagina solo le lingue con titolo scritto (stessa regola di `Cms\View\Components\Head`) e scarta le URL che `ResolveRobotsPolicyAction::isIndexable()` considera non indicizzabili; gli hreflang collegano solo le lingue elencate e `x-default` compare solo se la lingua predefinita e' fra quelle. Le URL di dettaglio dei moduli (`SitemapPathsContract`) restano senza restrizione di lingua. Dipendenza da sapere: se `ResolveRobotsPolicyAction` viene rinominata o spostata, `/sitemap.xml` risponde 500. `Cms` e' nell'elenco ammesso da `SitemapOwnershipTest`.
- Non verificato qui: le AC sui ticket (richiedono un modulo di dominio che registri una fonte `SitemapPathsContract`) e il contenuto delle URL di dettaglio oltre lo stato 200.

## stories/inbound-article-event-schema.story.md

<!-- source: stories/inbound-article-event-schema.story.md -->

---
id: IM-SEO-001
title: "Metadati e Schema.org per articoli ed eventi"
type: story
module: Seo
epic: "III Authoring Filament"
status: backlog
priority: P1
owner: module:Seo
scope: "laravel/Modules/Seo/docs/"
created: 2026-10-15
updated: 2026-10-15
tags: [bmad, seo, schema-org, accessibility]
qmd: "Article Event JSON-LD canonical metadata RSS SEO"
related: [IM-BLOG-002, IM-BLOG-003, IM-SIXTEEN-001]
issues: []
discussions: []
---
# Metadati e Schema.org per articoli ed eventi

## Richiesta / scopo
Come persona che cerca una guida o un evento voglio risultati coerenti, localizzati e non ingannevoli.

## Acceptance Criteria
- [ ] `Article` e `Event` JSON-LD derivano dai dati pubblicati del Blog.
- [ ] Date, luogo, stato, lingua, canonical e immagini rispettano i dati reali.
- [ ] Un contenuto non pubblicato non produce dati strutturati pubblici.
- [ ] RSS/sitemap sono inclusi solo se già supportati dal contratto Seo.

## Tasks / Subtasks
- [ ] Verificare helper/metadati Seo esistenti.
- [ ] Documentare mapping e casi mancanti.
- [ ] Aggiungere test di validità e locale quando ready.

## Owned File / Module Scope
Seo docs e implementazione Seo futura; nessuna logica tema.

## Testing / Verifica
JSON parse/schema validation, canonical/link locale e PHPStan.

## Dipendenze
IM-BLOG-002, IM-BLOG-003.

## stories/phpstan-zero-errors-seo.dev.md

<!-- source: stories/phpstan-zero-errors-seo.dev.md -->

---
title: "[DEV] PHPStan zero errori — Seo (namespace Datas)"
type: dev
module: Seo
story: "./phpstan-zero-errors-seo.story.md"
status: done
created: 2026-10-28
updated: 2026-10-28
tags: [phpstan, namespace, psr-4, bmad, seo, swarm]
---

# [DEV] PHPStan zero errori — Seo

## Technical Plan

- `namespace Modules\Seo\Datas;` in `app/Datas/MetatagData.php` e `app/Datas/SocialShareData.php`.
- `Modules\Seo\Data\` -> `Modules\Seo\Datas\` in 8 file di `app/` e `tests/` (Contract, Facade, Actions, `MetatagState`, widget, test).
- `SitemapDetailTemplatesTest`: modello Blog risolto da stringa + `instanceof Model`, skip se assente.

## Files to Modify

- `app/Datas/{MetatagData,SocialShareData}.php`, `app/Contracts/MetatagDataContract.php`, `app/Facades/Metatag.php`, `app/Adapters/MetatagState.php`, `app/Actions/GenerateSocialShareLinksAction.php`, `app/Actions/Metatag/{Merge,Replace}MetatagDataAction.php`, `app/Filament/Widgets/SocialShareWidget.php`
- `tests/Unit/Datas/*`, `tests/Unit/Actions/GenerateSocialShareLinksActionTest.php`, `tests/Feature/SitemapDetailTemplatesTest.php`
- docs: `README.md`, `04-datas.md`, `social-sharing-component.md`

## Verification

```bash
cd laravel && ./vendor/bin/phpstan analyse Modules/Seo --memory-limit=-1 --no-progress --error-format=raw
php -r 'require "vendor/autoload.php"; var_dump(class_exists("Modules\Seo\Datas\MetatagData"));'
```

Esito: 0 errori; autoload `Datas` = true, `Data` = false.

## Lessons Learned

- **Il namespace segue la cartella** (PSR-4 `Modules\Seo\ => app/`): `app/Datas/` => `Modules\Seo\Datas`. Rinominare solo l'una o l'altra rompe l'autoload e, a catena, ogni tipo che la usa (`mixed` che si propaga: 128 errori da una dichiarazione).
- Un riferimento a un modulo opzionale (Blog) non va scritto come `use`/`new` letterale: PHPStan lo vede anche in un ramo morto. Risolvere da stringa e restringere con `instanceof`.
- Restano `tests/Unit/Data/` e `tests/Unit/Datas/` con test gemelli (namespace test diversi, `Tests\Modules\Seo\Unit\Data` non PSR-4): da unire in una passata dedicata, senza cancellare qui.

## stories/phpstan-zero-errors-seo.story.md

<!-- source: stories/phpstan-zero-errors-seo.story.md -->

---
title: "[STORY] PHPStan zero errori — Seo (namespace Datas)"
type: story
module: Seo
status: done
priority: high
created: 2026-10-28
updated: 2026-10-28
tags: [phpstan, namespace, psr-4, bmad, seo, swarm]
---

# [STORY] PHPStan zero errori — Seo

## User Request

Swarm PHPStan sui Modules (baseline 1600 errori): zero errori nel modulo Seo risolvendo la causa, non l'errore (131 errori in 4 file).

## Analysis

**Una sola causa per 128 errori su 131.** `Modules\Seo\Datas\MetatagData` e `SocialShareData` risultavano "class not found" perche' i due file in `app/Datas/` dichiaravano `namespace Modules\Seo\Data;` (commit `0e5c581`, che aveva rinominato il namespace lasciando la cartella `Datas/`). Con l'autoload PSR-4 `Modules\Seo\ => app/` la classe `Modules\Seo\Data\MetatagData` non esiste su disco; `Adapters\MetatagManager` e i test in `tests/Unit/Data` importavano ancora `Datas\...`, mentre Actions, Facade, Contract, `MetatagState`, widget e `tests/Unit/Datas` importavano `Data\...`. A runtime `class_exists('Modules\Seo\Data\MetatagData')` era `false` fuori dal solo scan di PHPStan.

**Scopo.** `MetatagData` e' il DTO (Spatie Data + `Wireable`) con lo stato dei metatag della richiesta; `SocialShareData` alimenta `GenerateSocialShareLinksAction` e il widget. Namespace canonico scelto: `Modules\Seo\Datas` (cartella `app/Datas/`, stessa convenzione di `Modules\Xot\Datas`, `docs/04-datas.md`); il verso opposto avrebbe richiesto di spostare i file.

**Causa 2 (3 errori).** `tests/Feature/SitemapDetailTemplatesTest.php` importava `Modules\Blog\Models\Article`; il modulo Blog non e' in questo repo (Seo e' un modulo riusabile, Blog ne e' un consumatore opzionale via `SitemapPathsContract`). Il test ora risolve il modello dal container solo se la classe esiste e altrimenti salta con `Assert::markTestSkipped`.

## Result (PHPStan verificato 2026-10-28)

`./vendor/bin/phpstan analyse Modules/Seo` : **131 -> 0 errori**. `php -l` pulito sui file toccati. Autoload verificato: `Modules\Seo\Datas\{MetatagData,SocialShareData}` caricabili, `Modules\Seo\Data\MetatagData` no. Pest **non eseguito** (`.env.testing` = MySQL).

## Acceptance Criteria

- [x] Un solo namespace per i DTO, uguale alla cartella (`Modules\Seo\Datas`)
- [x] Nessun `use Modules\Seo\Data\...` residuo in `app/` e `tests/`
- [x] Test Blog-dipendente salta se Blog non e' installato, senza classi inesistenti nel codice
- [x] PHPStan: 0 errori sul modulo Seo
- [ ] Pest in sqlite (non eseguito)

## GitHub (tracciamento)

- Issue: TODO (gh non installato su questa macchina)
- Discussion: TODO

Dev story: [phpstan-zero-errors-seo.dev.md](./phpstan-zero-errors-seo.dev.md)

## stories/seo-site-defaults-hreflang-schema.story.md

<!-- source: stories/seo-site-defaults-hreflang-schema.story.md -->

---
title: "Seo: defaults di sito, hreflang, politica robots e schema.org per laravel/head"
type: story
module: Seo
status: review
priority: high
created: 2026-10-30
updated: 2026-10-30
tags: [seo, laravel-head, hreflang, robots, schema-org, defaults, queueable-actions]
qmd: "Seo Head::defaults hreflang alternates robots noindex schema Organization WebSite BreadcrumbList laravel/head actions Cms dipendenza circolare"
related:
  - ../../../../../docs/stories/seo-head-maximum-schema-org-hreflang.story.md
  - ../../../Cms/docs/stories/seo-head-component.story.md
  - ./inbound-article-event-schema.story.md
  - ../wiki/concepts/metatag-data-contract.md
---

# Seo: defaults di sito, hreflang, politica robots e schema.org

Corsia B della story [SEO al massimo del front office](../../../../../docs/stories/seo-head-maximum-schema-org-hreflang.story.md).
Il componente `<x-cms::head>` è della corsia A (Cms); qui stava il piano di **politica e dati**: cosa dire nel `<head>`, non come comporlo.

> **Esito:** la politica è stata realizzata, ma **in `Modules/Cms`** e non in Seo (vedi «Perché in Cms alla fine»). Questa story resta come
> traccia della decisione; gli acceptance criteria sotto indicano dove sta ciascun pezzo.

## Scopo

Come visitatore o crawler voglio che ogni pagina dichiari titolo, descrizione, lingua, alternative linguistiche, indicizzabilità e
dati strutturati corretti, così che i risultati di ricerca e le anteprime siano esatti e le pagine riservate non vengano indicizzate.

## Perché in Cms alla fine

Il piano iniziale metteva le Action in Seo, perché Seo possiede `MetatagData`, la sitemap e `RedirectToCanonicalPath`. Non regge:

1. **Dipendenza circolare.** Seo dipende da Cms (la sitemap legge `Modules\Cms\Models\Page`). Il componente vive in Cms e deve chiamare
   le Action: se stessero in Seo, Cms dipenderebbe da Seo.
2. **`Head::defaults()` è eager.** `laravel/head` esegue la closure al momento della registrazione (boot), non per richiesta: lingua,
   URL corrente e traduzioni non ci possono stare. `ApplySiteHeadDefaultsAction` come previsto non ha senso e non è stata scritta; i dati
   dipendenti dalla richiesta si scrivono a runtime nel componente.
3. **Una sola regola, due consumatori.** Head e sitemap leggono le stesse Action di Cms (`ResolveRobotsPolicyAction`,
   `ResolveWrittenLocalesAction`): la dipendenza Seo → Cms c'era già, nessuna nuova.

## Acceptance criteria

- [~] ~~`ApplySiteHeadDefaultsAction` in `Head::defaults()`~~ — **abbandonato** (defaults eager). Brand e descrizione del sito vengono dal
      tema (`pub_theme::header.brand.name`, `pub_theme::seo.site.description`), risolti per richiesta in `Cms\View\Components\Head`.
      Nessun segnaposto e nessuna chiave grezza `metatag.*`: senza dato il tag si omette.
- [x] `ResolveHreflangAlternatesAction` → `Modules/Cms/app/Actions/Head/`. URL assolute, self-reference, `x-default`, vuoto sotto due lingue,
      limitato alle lingue in cui la pagina è scritta.
- [x] `ResolveRobotsPolicyAction` → `Modules/Cms/app/Actions/Head/`. Un solo elenco `HIDDEN_SEGMENTS`, letto da head e sitemap.
- [x] `BuildHeadSchemaAction` → `Modules/Cms/app/Actions/Head/`: home `Organization` + `WebSite`; pagine interne entità pagina + `BreadcrumbList`.
      Niente `FAQPage` (rich result terminato il 7-5-2026), `HowTo`, `SearchAction`. `Cms\BuildPageSchemaAction` resta e viene riusata per l'entità pagina.
- [~] Una chiamata di pagina `Head::title(...)` non cancella le altre voci: il componente non chiama mai `Head::flush()`; **manca un test che lo provi**.
- [~] Test Pest senza database: 6 test verdi in esecuzione isolata (`ResolveWrittenLocalesActionTest`, `HeadSeoPolicyTest`); copertura di hreflang e schema ancora da scrivere.
      PHPStan `Modules` a 0 errori, niente `@phpstan-ignore`.

## Tasks

- [x] Fonte unica delle lingue: `ResolveWrittenLocalesAction` (lingue con titolo CMS non vuoto), usata da hreflang, robots e sitemap.
- [x] Mappare i tag di `x-cms::head` sui quattro strati di `laravel/head` (esito nell'hub e nel concept `laravel-head-layers-and-seo-checklist`).
- [x] Le Action e il collegamento al componente; `BuildSitemapAction` usa le stesse regole.
- [ ] Decidere con i dati del tenant il tipo dell'organizzazione (`Organization` o `LocalBusiness`) e quali proprietà (indirizzo, telefono, P.IVA, `sameAs`)
      pubblicare. **Decisione dell'utente:** finché mancano dati reali si pubblica solo nome, URL e logo.
- [ ] Test per hreflang (`build()` è pura) e per `BuildHeadSchemaAction`.
- [ ] Unificare con la corsia C (`BuildRobotsTxtAction::PRIVATE_SEGMENTS`) l'elenco dei segmenti riservati e togliere da `robots.txt` i `Disallow`
      per le aree `noindex`: con `Disallow` il crawler non legge il `noindex`.

## Owned File/Module Scope

Chiusa la corsia: i file stanno in `laravel/Modules/Cms/app/Actions/Head/`, `laravel/Modules/Cms/app/View/Components/Head.php`,
`laravel/Modules/Cms/tests/Unit/Actions/Head/`; in Seo solo `app/Actions/Sitemap/BuildSitemapAction.php` e questa documentazione.

## Claim

| Chi | Scope | Stato |
|---|---|---|
| sessione 56da8100 (claude) | Action in Cms, sitemap, documenti | fatto, in `review`; lock rilasciati |

## Dev Agent Record

- Misura (Playwright headless, solo GET, 8 pagine × 390/1280 px × chiaro/scuro): da 254 controlli falliti su 19 tipi a 28 su 1 tipo
  (`og-completo`: manca `og:image`, serve l'asset). CLS massimo 0,022. `/sitemap.xml` 200 con 36 URL (solo `it` e `en`).
- `/de` e `/es` restano `noindex` e senza hreflang finché il contenuto CMS non è tradotto; poi si indicizzano da soli.
- Dettagli, tabella dei difetti e numeri prima/dopo: hub e concept `laravel-head-layers-and-seo-checklist` (second brain).

## Non verificato

- Rich Results Test e Schema Markup Validator (richiedono una URL pubblica); Lighthouse (nessun display in questo ambiente).
- `Head::errors()` per le pagine di errore di Folio/Livewire; `wire:navigate` (i JSON-LD si accumulano nel DOM del browser).
- Asset sociali e icone assenti in `public/themes/Two/`: `images/social-share.jpg` (1200×630), `favicon.ico`, `favicon-180x180.png`, `site.webmanifest`.

## Ripartenza

Aprire l'hub, leggere «Esiti della revisione del componente» e l'elenco «Aperto»; controllare i lock con `claims-open.py`; poi partire dai test
mancanti (hreflang, schema, `Head::title` che non cancella le altre voci).

## Secondo giro (2026-10-30)

`BuildSitemapAction` non ha piu' una propria costante di pagine escluse: chiama `Cms\Actions\Head\ResolveRobotsPolicyAction::isPageIndexable($slug, $middleware)`, la stessa regola del `<head>`. Una pagina e' in sitemap se la sua lingua e' scritta (titolo **e** contenuto), non ha middleware `auth` e non e' una pagina di prova/riservata. Effetto misurato: 36 → 32 URL (fuori le due pagine di blog e due servizi con titolo inglese ma corpo italiano, ora `noindex`). Il test `tests/Unit/Actions/Robots/RobotsSegmentsMatchHeadPolicyTest.php` garantisce che ogni segmento chiuso da `robots.txt` (`BuildRobotsTxtAction::PRIVATE_SEGMENTS`) sia anche `noindex` nel `<head>`.

## GitHub (tracciamento)

- Issue: https://github.com/laraxot/base_techplanner_fila5/issues/18 (coordinamento multi-agente del repo base)
- Discussion: https://github.com/laraxot/base_techplanner_fila5/discussions/54
- Nota: riusate le due di coordinamento del repo base; nessuna issue o discussion nuova creata da questa passata (decisione dell'utente se aprirne una per modulo/tema owner).
