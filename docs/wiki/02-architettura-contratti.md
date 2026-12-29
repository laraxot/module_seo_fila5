# wiki/02-architettura-contratti.md - wiki canonical Seo (BMAD + second brain)

7 sorgenti consolidate lossless 2026-12-29: contenuti integrali sotto heading con path originale; duplicati esatti sha256 citati senza ripetere il corpo. Backup bundle+tar fuori repo sul server Ploi.

## architecture.md

<!-- source: architecture.md -->

---
title: "Seo: architettura"
type: architecture
status: active
module: Seo
tags: [seo, architettura, actions, adapters, contratti]
qmd: "seo architettura actions adapters datas contracts facade metatag sitemap robots indexnow middleware canonical filament dipendenze"
related:
  - ./metatag.md
  - ./configuration.md
  - ./adr/0002-search-engine-presence.md
  - ./adr/0003-sitemap-built-in-seo-fed-by-tagged-sources.md
  - ./adr/0001-robots-disallow-subset-of-head-noindex.md
---

# Seo: architettura

Seo rende trovabile il sito: sitemap e `robots.txt` dinamici, redirect canonici, metatag della pagina, link di
condivisione social, notifica IndexNow. Non ha modelli Eloquent e non ha migrazioni: lo stato che serve vive per
richiesta (metatag) oppure nel file di configurazione del tenant (`SeoConfigData`).

## Confini

- `module.json` dichiara `requires: Xot, Cms`. Il codice di `app/` importa solo `Modules\Seo`, `Modules\Xot` e
  `Modules\Cms`: lo impone `tests/Unit/Architecture/SitemapOwnershipTest.php`. Allungare la lista e' una decisione di
  architettura, non una comodita'.
- Seo non conosce i modelli dei moduli che lo usano. Un modulo con pagine di dettaglio da indicizzare implementa
  `SitemapPathsContract` e si registra col tag `SitemapPathsContract::TAG` (`seo.sitemap.paths`) nel proprio service
  provider: vedi [ADR sitemap](./adr/0003-sitemap-built-in-seo-fed-by-tagged-sources.md).
- L'esclusione dall'indice e' del `<head>` (`noindex`, deciso da Cms `ResolveRobotsPolicyAction`); `robots.txt` chiude
  solo un sottoinsieme di quelle aree: vedi [ADR robots](./adr/0001-robots-disallow-subset-of-head-noindex.md).

## Livelli del codice (`app/`)

| Cartella | Contenuto | Regola |
|----------|-----------|--------|
| `Actions/Metatag/` | `GetMetatagDataAction`, `MergeMetatagDataAction`, `ReplaceMetatagDataAction` | operazioni sullo stato dei metatag, vedi [metatag.md](./metatag.md) |
| `Actions/Sitemap/` | `BuildSitemapAction` (rotta `seo.sitemap`) | XML costruito dall'Action, `<lastmod>` solo se la sorgente ha una data vera |
| `Actions/Robots/` | `BuildRobotsTxtAction` (rotta `seo.robots`) | `Disallow` per `PRIVATE_SEGMENTS` in ogni lingua + `/admin`, `Sitemap:` assoluta |
| `Actions/IndexNow/` | `SubmitIndexNowAction`, `ServeIndexNowKeyAction` (rotta `seo.indexnow.key`) | contratti in [contracts/](./contracts/README.md) |
| `Actions/Url/` | `NormalizeLocalizedPathAction`, `ResolvePathAliasAction` | forma canonica dell'URL, usate dal middleware |
| `Actions/GenerateSocialShareLinksAction.php` | URL di condivisione | vedi [social-share.md](./social-share.md) |
| `Adapters/` | `MetatagFacadeAdapter`, `MetatagState` | coordinatore con stato per richiesta (singleton) |
| `Datas/` | `MetatagData`, `SeoConfigData`, `SocialShareData` | Spatie Laravel Data, cartella `Datas/` (non `Data/`) |
| `Contracts/` | `MetatagDataContract`, `SitemapPathsContract`, `SitemapLastModifiedContract` | suffisso `Contract`, mai `Interfaces/` |
| `Facades/Metatag.php` | API dei setter | punta a `MetatagFacadeAdapter` |
| `Http/Middleware/RedirectToCanonicalPath.php` | 301 alla forma canonica | middleware globale, vedi sotto |
| `Console/Commands/` | `seo:robots`, `seo:indexnow` | vedi [configuration.md](./configuration.md) |
| `Filament/` | `Dashboard`, `SettingPage`, widget `GenerateSitemapWidget` e `SocialShareWidget` | tutte le classi estendono `XotBase*`, mai `Filament\*` direttamente |
| `Providers/` | `SeoServiceProvider`, `RouteServiceProvider`, `EventServiceProvider`, `Filament/AdminPanelProvider` | provider minimale su `XotBaseServiceProvider` |

Residui storici nel codice: `app/Services/MetatagService.php.bak` e `app/Interfaces/MetatagDataInterface.php.bak`
(file rinominati, mai cancellati con `git rm`; nessun codice attivo li usa).

## Regole di costruzione

- **Niente `app/Services/` ne' `app/Support/`.** Logica senza stato = Action (`QueueableAction`, un solo `execute()`).
  Un coordinatore di facade con stato per richiesta non e' una Action: sta in `Adapters/`. E' la ragione per cui
  `MetatagService` e' diventato `MetatagFacadeAdapter` + `MetatagState` + tre Action.
- **Contratti** in `app/Contracts/` con suffisso `Contract`. Un'interfaccia "capacita'" (verbo/predicato) non porta il
  suffisso ma vive comunque in `Contracts/`. Solo le capacita' puramente Eloquent stanno in `Models/Contracts/`
  (raro in Seo). Quando il contratto appartiene a un altro modulo si usa quello, non se ne duplica uno.
- **Mai estendere `Filament\*`**: si estende lo specchio `Modules\Xot\Filament\...\XotBase*` allo stesso percorso
  relativo; se manca, si crea in Xot prima, mai come scorciatoia nel modulo.
- Alias e chiave IndexNow sono impostazioni del tenant (`SeoConfigData`), non costanti del codice.

## Redirect canonico

`SeoServiceProvider::boot()` antepone `RedirectToCanonicalPath` al kernel HTTP (non al router: il kernel risincronizza
il router a ogni richiesta, e il middleware deve agire prima della ricerca della rotta). Solo GET e HEAD. Una sola
risposta 301 anche quando le regole si sommano (`/IT/faqs/` -> `/it/faq`): prima `NormalizeLocalizedPathAction`
(lingua minuscola, niente doppio slash ne' slash finale), poi `ResolvePathAliasAction` (alias di pagina nella stessa
lingua). La query string resta com'era. Le lingue sono quelle di `config('laravellocalization.supportedLocales')`.

## Dipendenze e composer

- `Modules/Seo/composer.json` richiede `spatie/laravel-sitemap ^8.2`; `BuildSitemapAction` pero' costruisce l'XML da se' e
  non importa `Spatie\Sitemap`. Le dipendenze del dominio si dichiarano nel `composer.json` del modulo, mai in quello
  della radice: il plugin merge di nwidart unisce solo `Modules/*/composer.json` (mai `Themes/*/composer.json`).
- La sitemap si basa sulle pagine CMS (`Modules\Cms\Models\Page`) e sulle lingue di mcamara/laravel-localization.

## Principi

- *I metadati sono SEO gratis: si automatizzano.* Ogni pagina dichiara titolo, descrizione e tipo; l'autore non deve
  conoscere SEO.
- *Una URL per concetto.* La canonicalizzazione (redirect 301 + alias) evita la diluizione: la dichiarazione e'
  vincolante, non un suggerimento.
- *Lo stato dei metatag e' per richiesta, non persistente*: per questo non ci sono modelli. Un DTO tipizzato
  (`MetatagData`, Wireable per Livewire) basta, senza tabella ne' query.

## contracts/_template.md

<!-- source: contracts/_template.md -->

---
type: contract
status: proposed
action: <FQCN>
---

# <operazione> — contratto comportamentale

Classe o superficie: `<FQCN>`  
Riferimento nel codice: `@contract docs/contracts/<file>.md`

## Input

- <input e validazione>

## Output

- <risultato osservabile>

## Invarianti

| ID | Regola | Verifica |
|---|---|---|
| `<MODULE>-INV-1` | <regola che deve restare vera> | <test o controllo ripetibile> |

Gli ID sono stabili: un test Pest li usa come `group` (`--group=<MODULE>-INV-1`).

## Effetti collaterali

- <scritture, eventi, chiamate esterne o nessuno>

## Errori

- `<eccezione/status>` — <condizione>

## Non fa

- <confine esplicito del contratto>

## contracts/build-robots-txt-action.md

<!-- source: contracts/build-robots-txt-action.md -->

---
title: "Contratto — BuildRobotsTxtAction"
type: contract
action: "Modules\\Seo\\Actions\\Robots\\BuildRobotsTxtAction"
module: Seo
status: active
tags: [contract, action, seo, robots, noindex]
created: 2026-11-26
updated: 2026-11-26
related:
  - ../adr/0001-robots-disallow-subset-of-head-noindex.md
  - ../../app/Actions/Robots/BuildRobotsTxtAction.php
  - ../../app/Console/Commands/WriteRobotsTxtCommand.php
---

# BuildRobotsTxtAction

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`). Perche': ADR [0001](../adr/0001-robots-disallow-subset-of-head-noindex.md).
Sorgente: `app/Actions/Robots/BuildRobotsTxtAction.php`. Rotta `seo.robots` (`GET /robots.txt`); il comando `seo:robots` (`WriteRobotsTxtCommand`) ne scrive l'output su disco.
Sola lettura, ma un `Disallow` sbagliato chiude ai motori una pagina pubblica o nasconde un `noindex`.

## Input

- Le lingue supportate (`LaravelLocalization::getSupportedLocales()`), le costanti `PRIVATE_SEGMENTS` e `url('/sitemap.xml')`.

## Output

- `execute()`: testo `robots.txt` che comincia con `User-agent: *`, ha una riga `Disallow: /{lang}/{segmento}` per ogni lingua e segmento riservato, `Disallow: /admin`, `Disallow: /*/admin` e termina con `Sitemap: <URL assoluto>` e un a capo.
- `__invoke()`: `Response` 200, `Content-Type: text/plain; charset=UTF-8`.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| SEO-ROBOTS-INV-1 | Ogni segmento riservato (`auth`, `area-personale`, `dashboard`, `notifications`, `profile`) e' chiuso in ogni lingua supportata, e `/*/admin` e' chiuso. | `SEO-ROBOTS-INV-1` |
| SEO-ROBOTS-INV-2 | Il testo comincia con `User-agent: *`, dichiara la sitemap con URL assoluto e finisce con un a capo. | `SEO-ROBOTS-INV-2` |
| SEO-ROBOTS-INV-3 | La rotta risponde 200 in `text/plain`. | `SEO-ROBOTS-INV-3` |
| SEO-ROBOTS-INV-4 | Ogni segmento chiuso e' anche `noindex` nel `<head>` (`PRIVATE_SEGMENTS` ⊆ `ResolveRobotsPolicyAction::HIDDEN_SEGMENTS`): un `Disallow` non deve nascondere il `noindex` che toglie la pagina dall'indice. | `SEO-ROBOTS-INV-4` |
| SEO-ROBOTS-INV-5 | Il file scritto da `seo:robots` e' identico all'output dell'Action (e con `--dry-run` il comando non scrive). | `SEO-ROBOTS-INV-5` |

## Effetti collaterali

- Nessuno: l'Action costruisce testo. La scrittura su disco e' del comando `seo:robots` (`File::put` verso `public_path('robots.txt')` o `--path`).

## Errori

- Nessuna eccezione propria.

## Non fa

- Non decide cosa e' `noindex`: lo decide Cms (`ResolveRobotsPolicyAction`); qui si chiude solo un sottoinsieme.
- Non chiude `/api`, le pagine di prova (`/{lang}/tests`) ne' le aree di sviluppo: il file statico del progetto lo fa, l'Action no.
- Non garantisce che il web server serva il suo output: vedi «Limiti noti».
- Il test di INV-1 non controlla `Disallow: /admin` (senza lingua), che il codice scrive alla riga 41.

## Limiti noti

- **Nel progetto il file servito e' scritto a mano.** `public_html/robots.txt` ha 50 righe `Disallow`, non chiude `notifications` ne' `profile`, chiude `/api` e le aree di sviluppo, e `deploy.sh` non lancia `seo:robots` (`rg -n robots deploy.sh` e' vuoto). Le invarianti sopra valgono per l'Action; per il file statico vedi lo «Stato attuale» dell'ADR [0001](../adr/0001-robots-disallow-subset-of-head-noindex.md).

## contracts/build-sitemap-action.md

<!-- source: contracts/build-sitemap-action.md -->

---
title: "Contratto — BuildSitemapAction"
type: contract
action: "Modules\\Seo\\Actions\\Sitemap\\BuildSitemapAction"
module: Seo
status: active
tags: [contract, action, seo, sitemap, lastmod, hreflang]
created: 2026-11-26
updated: 2026-11-26
related:
  - ../adr/0003-sitemap-built-in-seo-fed-by-tagged-sources.md
  - ../adr/0002-search-engine-presence.md
  - ../../app/Actions/Sitemap/BuildSitemapAction.php
  - ../../routes/web.php
---

# BuildSitemapAction

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`). Perche': ADR [0003](../adr/0003-sitemap-built-in-seo-fed-by-tagged-sources.md) (chi costruisce la sitemap)
e [0002](../adr/0002-search-engine-presence.md) (`<lastmod>` e IndexNow). Sorgente: `app/Actions/Sitemap/BuildSitemapAction.php`. Rotta `seo.sitemap` (`GET /sitemap.xml`, `routes/web.php` riga 12);
chiamanti: la rotta (`__invoke()`) e il comando `seo:indexnow`, che legge la stessa sitemap per sapere quali URL inviare (`SubmitIndexNowCommand` riga 109).
Sola lettura, ma e' l'elenco che i motori di ricerca ricevono: se sbaglia, il sito non e' indicizzato o espone pagine che non deve.

Il sito non e' ancora indicizzato: nessuna invariante qui dice che una pagina entrera' nell'indice. Dicono cosa la sitemap contiene e cosa promette di non contenere.

## Input

- Le pagine CMS (`Modules\Cms\Models\Page`, righe dei JSON del tenant), le lingue supportate (`LaravelLocalization`), gli alias di percorso del tenant (`SeoConfigData::pathAliases()`).
- Le fonti registrate sotto `SitemapPathsContract::TAG` includono articoli ed eventi di Blog e i percorsi pubblici di Predict. `SitemapLocalizedPathsContract` specifica le lingue per percorso. `SitemapLastModifiedContract` fornisce date ISO 8601 come stringhe.

## Output

- `execute()`: stringa XML `<urlset>` con, per ogni pagina e ogni lingua in cui esiste, un `<url>` con `<loc>` assoluto, `<lastmod>` solo se c'e' una data e i link `xhtml:link` (`hreflang` per ogni lingua della pagina, piu' `x-default` verso la lingua predefinita).
- `__invoke()`: `Response` 200 con `Content-Type: application/xml; charset=UTF-8`.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| SEO-SITEMAP-INV-1 | `GET /sitemap.xml` risponde 200 con un XML che si legge come sitemap e contiene almeno una URL. | `SEO-SITEMAP-INV-1` |
| SEO-SITEMAP-INV-2 | I modelli di dettaglio senza record (`/{lang}/blog/view`, `/events/view`, `/services/view`) non compaiono mai: sono pagine vuote. | `SEO-SITEMAP-INV-2` |
| SEO-SITEMAP-INV-3 | Ogni percorso di una fonte taggata compare per ogni lingua supportata (il test controlla it ed en). Se cade, un contenuto di un modulo e' indicizzabile in una lingua sola. | `SEO-SITEMAP-INV-3` |
| SEO-SITEMAP-INV-4 | Una fonte taggata che implementa `SitemapLastModifiedContract` porta in sitemap la sua data di ultima modifica come `<lastmod>`: una pagina inviata dopo quella data non e' ripresentata a IndexNow, una inviata prima si'. Il test non controlla il formato ATOM del testo. | `SEO-SITEMAP-INV-4` |
| SEO-SITEMAP-INV-5 | Un percorso senza data vera non ha `<lastmod>`: mai una data inventata o uguale per tutti. | — (non dimostrato) |
| SEO-SITEMAP-INV-6 | Restano fuori: pagine di prova (`tests/`), `auth.*`, pagine dietro `auth`, pagine che hanno senso solo con un parametro, alias che reindirizzano (si elenca l'URL finale), URL `noindex` secondo Cms `ResolveRobotsPolicyAction`. Se cade, la sitemap elenca URL che il `<head>` o il redirect smentiscono. | — (non dimostrato nel pacchetto; provato, senza group, da `Modules/Fixcity/tests/Feature/Pages/SeoLinksTest.php`: test «serves a valid sitemap with the public pages in every language and nothing private», «lists only final urls, never one that redirects», «lists no url that robots.txt blocks») |
| SEO-SITEMAP-INV-7 | Con piu' lingue per una pagina, ogni `<url>` porta un `hreflang` per ciascuna delle sue lingue (per le pagine CMS: quelle in cui e' scritta; per le fonti taggate: tutte) e un `x-default` verso la lingua predefinita se presente. | — (non dimostrato: i test di Cms controllano gli hreflang del `<head>`, non quelli della sitemap) |
| SEO-SITEMAP-INV-8 | Ogni URL e' escapata come XML (`htmlspecialchars` con `ENT_XML1`, riga 170): un percorso con `&` o `'` non rompe il documento. | — (non dimostrato) |
| SEO-SITEMAP-INV-9 | L'ordine e' deterministico (per percorso, `ksort`) e una pagina CMS gia' vista conserva le sue lingue anche se una fonte taggata elenca lo stesso percorso (`??=`). | — (non dimostrato) |

## Effetti collaterali

- Nessuna scrittura, nessun evento, nessuna cache: ogni richiesta (e ogni `seo:indexnow`, a ogni deploy) rilegge i JSON delle pagine e interroga ogni fonte taggata.
- Per ogni fonte taggata: le query della fonte (per Blog, quattro `SELECT` su `articles`, vedi [ListPublishedArticlePathsAction](../../../Blog/docs/contracts/list-published-article-paths-action.md)).

## Errori

- Se una fonte taggata genera un’eccezione, la richiesta a `/sitemap.xml` può restituire 500.

## Non fa

- I moduli proprietari espongono i percorsi tramite i contratti della sitemap (ADR 0003).
- Non invia nulla ai motori: lo fa [SubmitIndexNowAction](submit-index-now-action.md); per Google conta la sitemap inviata da Search Console.
- Non decide cosa e' `noindex`: lo decide Cms `ResolveRobotsPolicyAction`; qui lo si applica.
- Non spezza la sitemap: il protocollo ammette 50.000 URL per file e la classe non ha un controllo (`rg 50000 Modules/Seo/app` e' vuoto). Con 4 lingue e un numero crescente di articoli e segnalazioni il limite e' raggiungibile; oggi non e' monitorato.

## Limiti noti

- Per le pagine CMS la data del file non e' affidabile (cambia a ogni checkout, DCP-167): `<lastmod>` c'e' solo se il JSON della pagina ha `updated_at`, e vale quanto e' aggiornato quel campo.
- La prova di INV-3 si ferma a due lingue su quattro e viene saltata (`markTestSkipped`) se Blog non e' installato o se nessun modulo registra il tag; un progetto con Blog registra il tag in `BlogServiceProvider`.
- Un modulo che si dimentica il tag non compare in sitemap e non c'e' alcun errore (conseguenza dichiarata nell'ADR 0003).

## contracts/search-site-for-agents-action.md

<!-- source: contracts/search-site-for-agents-action.md -->

---
title: "Contratto — SearchSiteForAgentsAction"
type: contract
action: "Modules\\Seo\\Actions\\Agents\\SearchSiteForAgentsAction"
module: Seo
status: active
tags: [contract, action, agenti-ai, route, well-known]
created: 2026-12-14
updated: 2026-12-14
related:
  - ../adr/0004-search-for-agents-endpoint.md
  - ../../app/Actions/Agents/SearchSiteForAgentsAction.php
  - ../../routes/web.php
  - ../../tests/Feature/Agents/SearchSiteForAgentsTest.php
---

# SearchSiteForAgentsAction

Ricerca del sito per gli agenti AI: `GET /.well-known/search?q=…` o `QUERY /.well-known/search` (corpo testo o JSON
`{"q": "…"}`). Rotta `seo.agents.search`, alla radice, senza middleware `web`. Convenzione «Search for Agents» di Cloudflare.

Test: `cd laravel && vendor/bin/pest Modules/Seo/tests/Feature/Agents/SearchSiteForAgentsTest.php`.

## Input

- `q` (query string) oppure il corpo della richiesta `QUERY`; massimo 300 caratteri.
- Le URL di `BuildSitemapAction::execute()` e le pagine CMS (`title`, `content_blocks` per lingua).

## Output

- 200 `text/markdown; charset=UTF-8`, `X-Robots-Tag: noindex`, `Cache-Control: public, max-age=3600`: `# Search results for: "q"`,
  poi fino a 10 risultati `## Titolo (score: 1.000)` / `Source: URL` / passaggio, separati da `---`; `No results.` se nessuno.
- 400 Markdown che spiega come chiedere, se la query è vuota.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| SEO-AGENTS-INV-1 | Markdown con fonte e punteggio, il primo a 1.000, senza cookie di sessione. | `SEO-AGENTS-INV-1` |
| SEO-AGENTS-INV-2 | Ogni `Source` è una `<loc>` della sitemap: niente pagine `noindex`, alias o lingue non scritte. | `SEO-AGENTS-INV-2` |
| SEO-AGENTS-INV-3 | `QUERY` con corpo testo o JSON dà lo stesso risultato. | `SEO-AGENTS-INV-3` |
| SEO-AGENTS-INV-4 | Query vuota → 400 con istruzioni; nessuna corrispondenza → `No results.` | `SEO-AGENTS-INV-4` |
| SEO-AGENTS-INV-5 | Nessun HTML né espressione Blade nei passaggi. | `SEO-AGENTS-INV-5` |
| SEO-AGENTS-INV-6 | Ogni pagina HTML ha i quattro meta `agent:*` (Cms `Head`). | `SEO-AGENTS-INV-6` |

## Effetti collaterali

Nessuno: sola lettura, nessuna sessione né cookie.

## Errori

Corpo JSON non valido → trattato come query vuota (400).

## stories/0008-harness-adr-contracts-governance.story.md

<!-- source: stories/0008-harness-adr-contracts-governance.story.md -->

---
title: "STORY — governance ADR e contratti (harness laravelday)"
type: story
status: done
date: 2026-11-26
owner: Seo
related:
  - ../adr/0003-sitemap-built-in-seo-fed-by-tagged-sources.md
  - ../../../Xot/docs/stories/0042-laravel-day-harness-adoption.story.md
  - ../../../Xot/docs/adr/0012-behavioral-contract-governance.md
---

# Governance ADR e contratti (harness laravelday)

## Obiettivo

Adottare il pattern workshop laravelday **a livello di package owner**: almeno un ADR substantive
(Contesto, Driver, Alternative, Decisione, Conseguenze, Conferma) e contratti locali, senza un secondo
workflow agente. Xot resta owner delle regole trasversali.

## Stato

- [x] ADR substantive owner: [sitemap taggata + IndexNow](../adr/0003-sitemap-built-in-seo-fed-by-tagged-sources.md)
- [x] Indice `docs/adr/README.md` aggiornato con link relativi
- [x] Gate `PackagesHaveContractsAndAdrTest` verde (substantive ADR + sezioni minime)

## Criteri di accettazione

- ≥1 ADR del package con tutte le sezioni substantive.
- Nessun nome file con date; docs solo nelle cartelle `docs/` esistenti.
- Nessun commit richiesto da questa story.

## stories/structured-data-and-serp.story.md

<!-- source: stories/structured-data-and-serp.story.md -->

---
title: "Dati strutturati e SERP: schema.org, rich results, meta per pagina"
type: story
module: Seo
status: done
created: 2026-11-19
updated: 2026-11-19
related: [../serp-strategy.md, ../promotion.md]
issues: [253]
---

# Dati strutturati e SERP

**Richiesta:** studiare schema.org e i rich snippet e fare tutto il necessario per salire nella SERP di Google.
**Premessa scritta nella strategia:** il primo posto non si garantisce; si fa tutto quello che dipende dal sito.

## Criteri di accettazione

- [x] Ricerca su Google Search Central 2025-2026 (tipi supportati e rimossi, linee guida contenuti) → `serp-strategy.md`.
- [x] Audit di tutte le pagine pubbliche (title, description, canonical, h1, JSON-LD, velocità).
- [x] Meta description presente ovunque (bug: il file di lingua del tenant la cancellava).
- [x] `meta_title`, `meta_description` per lingua e `schema_type` nelle pagine CMS, modificabili nel pannello Cms.
- [x] Descrizione dei mercati con le probabilità attuali o la risposta vincente (≤155 caratteri).
- [x] Organization (logo PNG ImageObject, descrizione, sameAs solo veri) + WebSite con publisher.
- [x] NewsArticle/Article con autore, editore, immagine, date; report con Dataset CC BY 4.0 + CSV.
- [x] Briciole con la sezione; CollectionPage/AboutPage/ContactPage.
- [x] Sitemap con `lastmod` per mercati (anche ultima previsione), articoli e report.
- [x] Chi siamo: metodo, risoluzione dei mercati, uso dell'AI; footer senza redirect e con il report.
- [x] Compressione e cache in `.htaccess` (verificate con Apache 2.4.58).
- [x] Privacy: tolta l'email dal JSON-LD dei profili.
- [x] Test Pest (Predict 6, Cms 4 nuovi + aggiornati, Xot 2), manuale capitolo 15 con screenshot (md + pdf).

## Emerso durante il lavoro

- La factory `Modules\Rating\Database\Factories\RatingMorphFactory` scrive una colonna `name` che `rating_morph` non ha
  (i test usano quella di Predict). Possibile causa di test rossi nel modulo Rating.
- Il CSS del tema pesa ~1 MB: le sorgenti Tailwind includono tutto il PHP dei moduli.
- Link social del footer (`twitter.com/predictplatform`, `discord.gg/predict`) da verificare.
- `HeadSeoPolicyTest` «page schema accepts the canonical URL…» fallisce già prima (test unitario senza applicazione).
