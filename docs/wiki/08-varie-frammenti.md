# wiki/08-varie-frammenti.md - wiki canonical Seo (BMAD + second brain)

14 sorgenti consolidate lossless 2026-12-29: contenuti integrali sotto heading con path originale; duplicati esatti sha256 citati senza ripetere il corpo. Backup bundle+tar fuori repo sul server Ploi.

## .env.example

<!-- source: .env.example -->

---
module: theme
topic: .env
canonical: ../../../Themes/docs/shared-components/.env.example
---

See canonical documentation: ../../../Themes/docs/shared-components/.env.example

## .gitignore

<!-- source: .gitignore -->

/build_*/
/node_modules/
/vendor/
/source/assets/build/
.env
npm-debug.log
/cache
-e 
# PHPStan documentation
docs/phpstan/
_docs/
archive/
agentdb.rvf

## completion-backlog.md

<!-- source: completion-backlog.md -->

---
title: "Seo — completion backlog"
type: note
status: draft
updated: 2026-10-26
tags: [docs, seo]
qmd: "seo   completion backlog seo"
---
# Seo — completion backlog

Status: partial and evidence-driven. This file is the canonical owner-local list for future work.

## Scope

This owner covers metadata, canonical URLs, sitemap, structured data, robots policy and locale alternates.

## Remaining work

- [ ] Inventory public, admin, queued and integration entry points; link each to a caller and test.
- [ ] Verify source purpose and domain invariant before editing any diagnostic or duplication.
- [ ] Audit authorization, privacy, nullable relations, localization and failure paths.
- [ ] Run focused syntax/PHPStan/tests from the documented Laravel root; mark bootstrap failures UNVERIFIED.
- [ ] Review Filament resources against XotBase and shared components against the data-driven reuse rule.
- [ ] Consolidate contradictory status documents by linking them here; do not delete historical evidence.
- [ ] Add or update a BMAD story in plans/stories and record durable decisions in this docs directory.

## Quality gates

- PHPStan uses laravel/phpstan.neon and mixed is last resort only at a real trust boundary.
- New business logic uses Queueable Actions/models/Data/events; no new Service or Controller without an ADR.
- Tests and fixtures are scoped to an isolated environment and never use destructive production commands.
- Any front-office change is checked at 375px, 768px and 1440px where applicable.
- After code changes run graphify update .; after durable findings update Second Brain/Hindsight.

## Evidence ledger

| Area | State | Evidence to add |
|---|---|---|
| Runtime behavior | unknown | focused command and output |
| Tests | partial | test path, bootstrap and result |
| PHPStan | verified at project gate | current command output |
| Security/privacy | partial | policy/allow-list and negative test |
| Localization | partial | locale matrix and missing-key audit |
| Documentation | partial | this file and linked decision/story |

## Open questions

- Which behavior is contractual for users and which is legacy compatibility?
- Which connection, filesystem disk or external provider is authoritative?
- Which failure must be retried, surfaced, redacted or skipped?

## Handoff

Work is ready for implementation only when the relevant story has explicit Acceptance Criteria, Testing strategy and Owned File/Module Scope.

## configuration.md

<!-- source: configuration.md -->

---
title: "Seo: configurazione, rotte e comandi"
type: reference
status: active
module: Seo
tags: [seo, configurazione, tenant, rotte, comandi, indexnow, robots, sitemap]
qmd: "seo configurazione SeoConfigData path_aliases indexnow_key SettingPage seo:robots seo:indexnow rotte sitemap.xml robots.txt config.php tenant"
related:
  - ./architecture.md
  - ./adr/0002-search-engine-presence.md
  - ./contracts/README.md
---

# Configurazione, rotte e comandi

## Configurazione

| Dove | Cosa |
|------|------|
| `config/config.php` del modulo | solo `name` (`Seo`), `icon` (`fas-superscript`), `navigation_sort` (`1`) |
| `config/{tenant}/seo.php` | impostazioni del tenant, lette con `SeoConfigData::make()` (non con `config('seo.config...')`: il config del modulo sostituirebbe quel ramo e un valore del tenant non arriverebbe) |
| `Modules\Seo\Filament\Pages\SettingPage` | form per modificare `seo.php`, solo super-admin |

`SeoConfigData` (`app/Datas/SeoConfigData.php`) ha due impostazioni:

- **`path_aliases`**: lista di righe `{alias, target}` con percorsi senza lingua (`''` = home). Default: `about` ->
  `chi-siamo`, `contatti` -> `contacts`, `cookie` -> `cookies`, `faqs` -> `faq`, `home` -> `''`. Il middleware
  `RedirectToCanonicalPath` risponde 301 nella stessa lingua e `BuildSitemapAction` non elenca l'alias. Una lista e non una
  mappa, perche' `SaveTenantConfigAction` fonde le mappe per chiave e un alias tolto dal form tornerebbe nel file.
  `pathAliases()` scarta cicli, catene e righe con alias uguale al bersaglio; la `SettingPage` segnala queste righe
  invece di salvarle in silenzio. Per ritirare un alias basta togliere la riga: la pagina torna a rispondere 200.
- **`indexnow_key`**: chiave IndexNow del sito, 8-128 caratteri `[A-Za-z0-9-]`. Non e' un segreto (il protocollo la
  pubblica in `/{chiave}.txt`). Vuota = IndexNow spento: nessun file servito, nessun invio. `indexNowKey()` restituisce
  la chiave solo se ha il formato valido.

Titolo e descrizione del sito stanno nel file `metatag` del tenant; l'indicizzazione del `<head>` e' di Cms. Non si
duplicano in Seo.

## Rotte (`routes/web.php`, alla radice, senza prefisso di lingua)

| Rotta | Nome | Action |
|-------|------|--------|
| `GET /sitemap.xml` | `seo.sitemap` | `BuildSitemapAction` (`application/xml`) |
| `GET /robots.txt` | `seo.robots` | `BuildRobotsTxtAction` (`text/plain`) |
| `GET /{key}.txt` (`[A-Za-z0-9-]{8,128}`) | `seo.indexnow.key` | `ServeIndexNowKeyAction`: 404 per ogni chiave diversa da quella configurata |

Le Action sono invocabili: `route:cache` non ammette closure. La rotta della chiave e' dopo `robots.txt` perche' le
rotte si confrontano in ordine di registrazione.

## Comandi artisan

| Comando | Cosa fa |
|---------|---------|
| `php artisan seo:robots [--path=] [--dry-run]` | scrive in `public/robots.txt` lo stesso contenuto della rotta; da lanciare a ogni deploy |
| `php artisan seo:indexnow [--all] [--url=*] [--dry-run]` | invia a IndexNow le URL della sitemap nuove o con `<lastmod>` piu' recente dell'ultimo invio; stato in `storage/app/seo/indexnow-submitted.json`; senza chiave non fa nulla |

Perche' `robots.txt` va scritto anche come file: se il web server cerca prima il file statico e ricade su Laravel con
`error_page 404`, la rotta arriva con stato 404 e Google ignora il contenuto, sitemap compresa. Il widget Filament
`GenerateSitemapWidget` (pulsante "Genera/rigenera sitemap" nella Dashboard del modulo) scrive in modo analogo
`public/sitemap.xml` con lo stesso XML della rotta.

## Interfaccia di amministrazione

- `Filament\Pages\Dashboard` (estende `XotBaseDashboard`): widget `sitemap` (`GenerateSitemapWidget`).
- `Filament\Pages\SettingPage`: alias di pagina e chiave IndexNow.
- Traduzioni: `lang/{it,en,de,es}/social_share.php` e `generate_sitemap_widget.php`; `lang/{it,en}/setting.php`;
  `lang/it/redirect_to_canonical_path.php`.

## metatag.md

<!-- source: metatag.md -->

---
title: "Seo: metatag della pagina"
type: concept
status: active
module: Seo
tags: [seo, metatag, facade, adapter, dto, contract]
qmd: "seo metatag facade adapter state MetatagData MetatagDataContract Contracts Interfaces datas open graph canonical robots"
related:
  - ./architecture.md
  - ./social-share.md
---

# Metatag della pagina

Titolo, descrizione, robots, canonical e campi Open Graph di ogni pagina del front e del back office passano da un
unico punto: la facade `Modules\Seo\Facades\Metatag`.

## Flusso

```
Metatag::setTitle('...')            facade (app/Facades/Metatag.php)
  -> MetatagFacadeAdapter           coordinatore, singleton (SeoServiceProvider::register)
       -> MergeMetatagDataAction    unisce il frammento allo stato
            -> MetatagState         singleton per richiesta, campo `data: MetatagDataContract`
Metatag::get()                      GetMetatagDataAction -> MetatagState->data
Metatag::set([...])                 ReplaceMetatagDataAction: sostituisce lo stato intero
```

- Tutti i setter (`setTitle`, `setDescription`, `setKeywords`, `setColors`, `setRobots`, `setCanonical`, `setImage`,
  `setLocale`, `setType`, `setSiteName`, `setUrl`, `setAuthor`, `setPublishedTime`, `setModifiedTime`) uniscono un
  frammento (`array_merge` sui dati correnti); `set()` ricrea lo stato da zero. L'API e' quella del vecchio
  `MetatagService`, rimosso: i chiamanti non sono cambiati.
- `MetatagState` e' per richiesta: non c'e' tabella, non si persiste nulla e non serve cache.
- La vista che emette i tag e' il componente Blade `seo::components.head` (`resources/views/components/head.blade.php`):
  `meta robots`, Open Graph (`og:type`, `og:title`, `og:description`, `og:url`, `og:image`, `og:site_name`,
  `og:locale`), Twitter Card `summary_large_image` e un JSON-LD `WebSite` (nome, url, lingua, descrizione).

## `MetatagData`

DTO `Spatie\LaravelData\Data` (`app/Datas/MetatagData.php`), `Wireable` per Livewire. Tiene un array grezzo e lo espone
con getter tipizzati, ognuno con un valore di ripiego:

| Getter | Ripiego |
|--------|---------|
| `getTitle()`, `getDescription()`, `getKeywords()` | stringa vuota |
| `getRobots()` | `index, follow` |
| `getType()` | `website` |
| `getLocale()` | `app()->getLocale()` |
| `getSiteName()` | `config('app.name')` |
| `getCanonical()`, `getImage()`, `getUrl()`, `getAuthor()` | `null` |
| `getPublishedTime()`, `getModifiedTime()` | `null` (oggetto `DateTimeInterface`) |
| `getColors()`, `get($key, $default)`, `has($key)`, `toArray()`, `toLivewire()` | accesso generico ai campi |

Esempio:

```php
use Modules\Seo\Datas\MetatagData;

$metatag = MetatagData::from(['title' => 'Titolo', 'description' => 'Descrizione']);
```

Titolo e descrizione di default del sito stanno nel file `metatag` del tenant (modulo Tenant), non in
`SeoConfigData`; l'indicizzazione del `<head>` e' di Cms.

## `MetatagDataContract`

`app/Contracts/MetatagDataContract.php` fissa cosa puo' leggere un consumatore (facade, Blade, Livewire) senza legarsi
alla classe concreta `MetatagData`; la facade e l'adapter dichiarano `get(): MetatagDataContract`.

- Il contratto sta in `app/Contracts/` e non in `app/Interfaces/`, con suffisso `Contract` (stesso linguaggio di
  `Illuminate\Contracts\*`). Non sta in `Models/Contracts/` perche' `MetatagData` e' un DTO, non un modello Eloquent:
  quella cartella e' per le sole capacita' Eloquent.
- Nuovo contratto nel modulo: file `*Contract.php`, namespace `Modules\Seo\Contracts`, implementazione concreta in
  `Datas/`, `Actions/` o `Models/`, e un test `toBeInstanceOf(*Contract::class)`.
- Test di riferimento: `tests/Unit/Datas/MetatagDataTest.php`, `tests/Feature/MetatagFacadeAdapterTest.php`,
  `tests/Unit/Adapters/MetatagFacadeAdapterExtendedTest.php`, `tests/Unit/Facades/MetatagFacadeTest.php`,
  `tests/Unit/Actions/Metatag/ReplaceMetatagDataActionTest.php`.

## Storia della conversione

`app/Services/MetatagService.php` era un accumulatore con stato per richiesta, registrato come singleton e usato dietro
la facade. Non e' diventato una Action perche' una `QueueableAction` espone un solo `execute()` senza stato e
spezzerebbe la semantica della facade. Stato e coordinamento sono andati in `Adapters/`, le mutazioni in Action.
`MetatagManager`, il vecchio service e i doppioni `app/Data/*` non avevano piu' chiamanti e sono stati rimossi con i
test che coprivano solo loro (issue #64). Resta aperta una domanda di architettura: esiste anche un `MetatagData` in Xot;
Seo tiene il proprio tipo perche' il contratto lo rende sostituibile.

## philosophy-religion.md

<!-- source: philosophy-religion.md -->

---
title: "PHILOSOPHY"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "PHILOSOPHY"
issues: []
discussions: []
status: stale
---

> Nota 2026-10-08 (docs-audit): cita file che nel modulo non esistono (config/seo.php, resources/views/layouts/app.blade.php, resources/views/vendor/seo/meta.blade.php), verificato il 2026-10-08. Contenuto non riscritto, verificare prima di usarlo.

# SEO Module Philosophy

## RELIGIONE: SEO Dogmas

The Seo module is built on three immutable truths about search engines:

1. **Metadata is destiny.** Titles, descriptions, structured data are the only language Google speaks natively. Everything else is inference. Your site is invisible without proper meta tags.

2. **Canonicalization prevents dilution.** Duplicate content is SEO cancer. One URL per concept, enforced through canonical links. Not suggestions—declarations.

3. **Links earn authority.** The only currency search engines truly respect. Relevance, diversity, velocity matter. No shortcuts.

The module enforces these dogmas:
- Every page must declare its title, description, and intent (type: website|article|product)
- Canonical URLs prevent the tragedy of diffuse PageRank across multiple URLs
- Robots directives manage crawl budget (index, follow, noindex, nofollow)
- Open Graph and Twitter Card metadata make content shareable, earning social signals
- Published/modified time stamps signal freshness to engines

**Reality check:** SEO is not magic. It's a translation layer between your content and machines that don't understand human language. Treat metadata as seriously as you treat your database schema.

---
## FILOSOFIA: Architecture as Principle

### Why no models? The trait-free paradox.

The Seo module deliberately avoids Eloquent models in favor of **stateful adapters and immutable data objects**. This is philosophical, not accidental.

**Why:**

1. **SEO state is request-scoped, not persistent.** Meta tags for a page are computed per-request (page context, locale, user), not stored in the database. A model would suggest persistence where none exists. Using a model here is like storing the HTTP request body—technically possible, philosophically wrong.

2. **Actions are stateless, adapters hold state.** The module separates concerns:
   - `MetatagFacadeAdapter` (Adapter): Façade coordinator using `MetatagState` for storage and `app/Actions/Metatag/` for writes
   - `GetMetatagDataAction`, `MergeMetatagDataAction`, `ReplaceMetatagDataAction` (Actions): Pure, queueable operations on state
   - `MetatagState` (Scoped container): Per-request container for the accumulated metadata
   
   This inverts the typical pattern. Rather than a model managing its own persistence, the adapter coordinates the state lifecycle, and actions modify it atomically.

3. **Spatie Data objects are schema without persistence.** `MetatagData` is a DTO (data transfer object) using Spatie's `LaravelData`. It provides:
   - Type safety without a table
   - Wireable serialization for Livewire without Eloquent overhead
   - Immutable semantics (constructed fresh, not fetched)
   - No N+1 queries because there's no query

4. **Trait injection would be wrong.** In FixCity, if a model (Page, Product, Issue) needs SEO metadata, it should not implement a trait like `HasMetadata` that assumes a `metadata` column or relationship. Instead:
   - The page view calls `Metatag::setTitle($page->title)` at render time
   - The action layer (e.g., in a controller or Folio page) constructs the metadata
   - No coupling between the data model and the SEO layer

### Integration with CMS/TechPlanner

The Seo module integrates at the **view layer**, not the model layer:

```php
// In a Folio page (pages/posts/[slug].blade.php)
@volt
<?php
use function Livewire\Volt\{state};

state(['post' => null]);

// Populate SEO metadata from post context
$this->dispatch('seo:set-metadata', [
    'title' => $this->post->title,
    'description' => $this->post->excerpt,
    'image' => $this->post->featured_image,
    'published_time' => $this->post->published_at,
]);
?>

<h1>{{ $this->post->title }}</h1>
...
@endvolt
```

The CMS (TechPlanner's content module) provides the content; SEO provides the visibility layer.

---

## POLITICA: Meta Tag Rules & Governance

### Core Meta Tags

| Tag | Purpose | Max Length | Rule |
|-----|---------|------------|------|
| `<title>` | Page identity in SERPs | 50–60 chars | Include keyword naturally. Brand at end if space. |
| `<meta name="description">` | The pitch in search results | 150–160 chars | Answer "what is this page about?" in plain language. |
| `<meta name="keywords">` | Topics (legacy signal, low weight) | 200+ chars | Comma-separated, primary phrase first. Not stuffing. |
| `<meta name="robots">` | Crawl/index directives | N/A | `index, follow` (default); `noindex` for temp pages. |
| `<link rel="canonical">` | Authoritative URL | N/A | Must be absolute URL. Self-referential on canonical version. |

### Open Graph Tags (Social Richness)

| Tag | Purpose | Example |
|-----|---------|---------|
| `og:title` | Facebook share title | Same as `<title>` if under 60 chars |
| `og:description` | Facebook share description | Same as `<meta description>` |
| `og:image` | Facebook share image | 1200x630px minimum. Hosted on CDN. |
| `og:type` | Content type | `website`, `article`, `product`, `video` |
| `og:url` | Canonical URL for sharing | Must match page's canonical |

### Twitter Cards (Thread Richness)

| Tag | Purpose | Example |
|-----|---------|---------|
| `twitter:card` | Card type | `summary_large_image`, `summary`, `player` |
| `twitter:title` | Tweet-length title | Max 70 chars |
| `twitter:description` | Tweet context | Max 200 chars |
| `twitter:image` | Thread image | 1200x675px, 5MB max |

### Canonical URL Rules

1. **Self-referential on canonical version.** `<link rel="canonical" href="https://example.com/page">` on `/page`.
2. **Absolute, not relative.** Always `https://example.com/page`, never `/page`.
3. **Chain prevention.** Never point a canonical to another canonical. Always point to the true source.
4. **Protocol consistency.** HTTPS canonical on HTTPS page. HTTP canonical on HTTP page (but why would you have HTTP?).
5. **Trailing slash consistency.** Decide once: `/page` or `/page/`. Don't canonical `/page/` to `/page` and vice versa.

### Robots Directive Rules

| Directive | Meaning | Use Case |
|-----------|---------|----------|
| `index, follow` | Index page, follow links (DEFAULT) | Public content, discoverable |
| `noindex, follow` | Don't index, but crawl links | Login pages, temp content, password-protected pages |
| `noindex, nofollow` | Ignore completely | Duplicate staging URLs, spam landing pages |
| `index, nofollow` | Index page, don't follow links | Scraped content, unreliable sources |

---

## SCOPO: Search Engine Optimization in FixCity

FixCity is a **civic infrastructure prediction and issue tracking platform**. SEO goals:

1. **Discoverability by location + problem.** Citizens search "pothole Via Roma" or "street light broken Milan 2025." Content must rank for local, intent-specific queries.

2. **Issue visibility.** Each reported issue page (issue detail) must be crawlable and indexable so searches for "issue #12345" find it.

3. **Authority through content.** Blog posts, research, trend analysis on civic issues build backlinks and topical authority.

4. **Social sharing virality.** When citizens share an issue or insight, the preview card (image, description, title) should be compelling.

5. **Trust signals.** Schema.org markup (structured data) tells Google this is a legitimate civic platform, not spam.

**Financial impact:** Organic traffic to FixCity → Issue awareness → Civic engagement → Value creation. SEO is a growth lever, not cosmetic.

---

## ZEN: The Essence

The Seo module is small, stateless, and coordinated:

- **No database burden.** No migrations, no tables, no query optimization.
- **Per-request scope.** Metadata is built fresh for each page, expired at the end of the request.
- **Façade coordination.** The `Metatag` façade accumulates metadata through simple setter methods. No magic.
- **Action atomicity.** Three immutable actions (`Get`, `Merge`, `Replace`) handle all mutations.
- **Wireable elegance.** Metadata serializes to Livewire components without friction.

**Philosophy:** SEO metadata is configuration, not data. Treat it like a view model, not a database row.

---

## LIBRERIE DA INSTALLARE

The module is lean. Core dependencies are inherited from the Laravel ecosystem:

| Library | Why | Version |
|---------|-----|---------|
| `spatie/laravel-data` | Type-safe DTOs, Wireable serialization | 4.19.1+ |
| `spatie/laravel-queueable-action` | Atomic actions with optional queueing | 2.16.2+ |
| `livewire/livewire` | Request-scoped component state, two-way binding | 4.x+ |
| `filament/filament` | Admin UI for SEO configuration | 5.x+ |

**Optional (recommended for production):**

| Library | Why | Integration |
|---------|-----|-------------|
| `spatie/laravel-sitemap` | XML sitemap generation | Custom command |
| `spatie/robots-txt` | Dynamic robots.txt generation | Custom route |
| `moz/seomoz` or `semrush-api` | SEO metrics (rank tracking, backlink data) | Queued jobs |
| `schema-org/schema` | PHP Schema.org vocabulary | Custom renderer |

**Do NOT install:**
- `yoast/wordpress-seo` (WordPress-only, overfitted)
- `rankmath/seo-rank-math` (WP plugin, architectural mismatch)
- Full-stack SEO platforms (Ahrefs API, SEMrush API) until data exists to analyze

---

## FUTURE IMPLEMENTAZIONI

### Phase 1: Structured Data (Schema.org / JSON-LD)

```php
Metatag::setStructuredData([
    '@context' => 'https://schema.org',
    '@type' => 'WebPage',
    'name' => $page->title,
    'description' => $page->description,
    'image' => $page->featured_image,
    'author' => [
        '@type' => 'Person',
        'name' => $page->author->name,
    ],
    'datePublished' => $page->published_at->toIso8601String(),
    'dateModified' => $page->updated_at->toIso8601String(),
]);
```

This helps Google parse pages as articles, local businesses, products, events. Critical for rich snippets.

### Phase 2: Sitemap Generation

```bash
php artisan seo:generate-sitemap
```

Crawl Folio routes, generate `sitemap.xml`, serve at `/sitemap.xml`, list in `robots.txt`. Batch-generate sitemaps for large sites (>50K URLs).

### Phase 3: Robots.txt Dynamic Rules

```php
// routes/web.php
Route::get('/robots.txt', RobotsTextController::class);

// RobotsTextController generates:
// User-agent: *
// Allow: /
// Disallow: /admin
// Disallow: /api/
// Sitemap: https://example.com/sitemap.xml
```

### Phase 4: Analytics Integration

- **GA4 integration:** Track organic traffic, landing pages, conversion paths
- **Rank tracking:** Monitor keyword positions weekly
- **Backlink monitoring:** Track new/lost links via Moz API or Ahrefs API
- **Core Web Vitals dashboard:** LCP, FID, CLS metrics from PageSpeed Insights API

### Phase 5: AI-Powered Content Optimization

- Suggest title/description improvements via Claude API
- Analyze content readability, keyword density (not stuffing)
- Recommend internal linking opportunities
- Detect competitor content gaps

---

## COMPETITORS & INSPIRATIONS

### Yoast SEO (WordPress)

**What it does right:**
- Traffic light system (green = optimized, orange = needs work, red = missing)
- Readability analysis (sentence length, passive voice)
- Keyword optimization suggestions

**Why we don't copy it:**
- WordPress-centric plugin architecture
- Opinionated, not customizable
- Over-engineered for blogs (FixCity is SaaS, not publishing)

### RankMath (WordPress)

**What it does right:**
- Schema.org builder UI (drag & drop)
- Google Search Console integration
- Rank tracking built-in

**Why we don't copy it:**
- Proprietary data (ranks, backlinks) requires ongoing API costs
- Optimized for small sites, breaks at scale (>100K pages)

### Laravel SEO (Spatie)

**What we learn:**
- Spatie's philosophy: "Do one thing well, don't do everything."
- Use the Laravel ecosystem (Eloquent, migrations) where it fits
- Use Spatie Data objects where it doesn't

**Why different:**
- We avoid Eloquent models for metadata (they imply persistence)
- We use adapters + actions instead of traits/middleware

### Google Search Central (Canonical Authority)

**Principles adopted:**
- Canonical URL is a hint, not a rule (Google can ignore it if nonsensical)
- Robots.txt blocks crawling, not indexing (use noindex for indexing control)
- Structured data must be accurate (false data = spam signal)

---

## BEST PRACTICES

### 1. Title Optimization

✓ **Do:**
```html
<title>Pothole Report Via Roma Milano — FixCity</title>
```
- Keyword at start (pothole)
- Geographic modifier (Milano)
- Brand at end (FixCity)
- Natural, readable, scannable
- 55–60 chars

✗ **Don't:**
```html
<title>FixCity - The Best Civic Platform for Reporting Issues and Tracking Infrastructure Problems in Italy and Beyond</title>
```
- Bloated (120+ chars, truncated in SERPs)
- Keyword diluted
- Unnatural phrasing

### 2. Description Optimization

✓ **Do:**
```html
<meta name="description" content="Report potholes, streetlight outages, and infrastructure issues on Via Roma, Milano. Tracked by city officials. See updates in real time.">
```
- 155 chars
- Includes intent (report, track)
- Call-to-action implicit (see updates)
- Matches search query language

✗ **Don't:**
```html
<meta name="description" content="Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.">
```
- Filler text
- No relevance to page
- User skips in SERPs

### 3. Canonical URL Enforcement

✓ **Do:**
```php
// Every page declares its canonical
Metatag::setCanonical(route('issues.show', ['issue' => $issue->id]));
```

✗ **Don't:**
```php
// Assume search engines will figure it out
// Multiple URLs serve the same content:
// /issue/123
// /issue?id=123
// /issues/123
// None declares canonical
```

Duplicate content dilutes ranking power across variants.

### 4. Open Graph for Shareability

✓ **Do:**
```php
Metatag::setOgTitle($issue->title); // Max 65 chars
Metatag::setOgDescription($issue->summary); // Max 155 chars
Metatag::setOgImage($issue->featuredImage->url); // 1200x630px
Metatag::setOgType('article');
```

✗ **Don't:**
```php
// Omit OG tags
// Assume Twitter/Facebook will scrape the page
// No image (platforms show gray box)
```

Social sharing is organic traffic. Optimize it.

### 5. Robots Directives

✓ **Do:**
```php
// Index content pages
Metatag::setRobots('index, follow');

// Block temporary pages
if ($page->isTemporary()) {
    Metatag::setRobots('noindex, follow');
}

// Block low-value pages
if ($page->isAutoGenerated()) {
    Metatag::setRobots('noindex, nofollow');
}
```

✗ **Don't:**
```php
// Block everything with noindex
// Hides valuable content from search

// Use nofollow globally
// Prevents PageRank flow to important pages
```

---

## BAD PRACTICES

### 1. Keyword Stuffing

✗ **Bad:**
```html
<title>Pothole Report Milan Pothole Pothole Milan Report Milan Pothole</title>
<meta name="description" content="Pothole report, potholes, pothole reporting, Milan potholes, pothole Milan, potholes Milan...">
```

- Keyword repeated unaturally
- Penalized by Google's spam algorithm
- Unreadable (users click away)

✓ **Fix:**
```html
<title>Pothole Report Via Roma Milano — FixCity</title>
<meta name="description" content="Report potholes on Via Roma, Milano. Real-time tracking and city official updates.">
```

### 2. Thin Content

✗ **Bad:**
```html
<h1>Issue #45678</h1>
<p>Pothole on street.</p>
```

- <100 words per page
- No context, no intent signal
- Google ranks longer, more detailed content higher

✓ **Fix:**
```html
<h1>Pothole Reported on Via Roma, Milano</h1>
<p>A pothole 30cm wide was reported on Via Roma, 2.4km south of Duomo...</p>
<h2>Status Updates</h2>
<ol>
  <li>Reported 2025-01-15</li>
  <li>Acknowledged by city 2025-01-16</li>
  <li>Repair scheduled for 2025-02-01</li>
</ol>
```

At least 300 words of unique, relevant content per page.

### 3. Duplicate Content Without Canonicals

✗ **Bad:**
```
/issue/123
/issues/123
/problems/123
/reports/123
```

All serve identical content, no canonicals. PageRank diluted across 4 URLs.

✓ **Fix:**
```
/issues/123 (canonical)

/issue/123 → canonical to /issues/123
/problems/123 → canonical to /issues/123
/reports/123 → canonical to /issues/123
```

One URL per concept.

### 4. Misleading Metadata

✗ **Bad:**
```php
// Page is about pothole, but metadata says:
Metatag::setTitle('Free iPhone 15 — Claim Yours Now!');
```

- Misleading title ≠ bait-and-switch spam
- User clicks, sees pothole, bounces immediately
- High bounce rate signals low quality to Google
- Potential manual penalty

✓ **Fix:**
```php
Metatag::setTitle('Pothole Via Roma Milano — Report and Track');
```

Metadata must match page content.

### 5. Noindex Everything

✗ **Bad:**
```php
// In robots middleware or config
Metatag::setRobots('noindex, nofollow');
```

- Platform invisible to search engines
- Zero organic traffic
- No growth lever

✓ **Fix:**
```php
// Index public content
// Noindex only temp/private pages
if (!$page->isPublished() || $page->isPrivate()) {
    Metatag::setRobots('noindex, follow');
}
```

---

## FALSE FRIENDS: SEO Misconceptions

### 1. Robots.txt Controls Indexing

**Misconception:** Setting `Disallow: /` in robots.txt prevents indexing.

**Reality:** Robots.txt blocks crawling, not indexing. If a URL is linked externally, Google can index it without crawling it. Use `<meta name="robots" content="noindex">` to prevent indexing.

**Implication:** Never rely on robots.txt alone to hide pages.

### 2. Canonical Chains Are OK

**Misconception:** Canonical chains (A→B→C→D) are fine as long as D is the true source.

**Reality:** Each redirect/canonical adds latency. Google may not follow the chain. Always canonical directly to the canonical source.

```
✗ Bad:   /page → canonical to /pages → canonical to /canonical/page
✓ Good:  /page → canonical to /canonical/page
         /pages → canonical to /canonical/page
```

### 3. More Backlinks = Higher Rank

**Misconception:** 100 backlinks always beats 10 backlinks.

**Reality:** Quality >> quantity. 1 link from a domain with DA (Domain Authority) 60+ is worth more than 100 links from domains with DA 10.

**Implication:** Don't chase link volume. Pursue topical, authoritative links.

### 4. Keywords in Title Guarantee Ranking

**Misconception:** Including a keyword in the title guarantees a top-10 rank.

**Reality:** Title is one of ~200 ranking factors. Content quality, backlinks, user experience, freshness matter more.

**Implication:** Don't over-optimize the title. Write for humans first, keywords second.

### 5. Meta Description Affects Rankings

**Misconception:** Optimizing meta descriptions improves rank.

**Reality:** Meta description is a CTR (click-through rate) factor, not a ranking factor. It affects visibility by making the result more clickable in SERPs.

**Implication:** Write compelling descriptions. They drive traffic, not rank.

### 6. Soft Redirect vs Hard Redirect

**Misconception:** Soft redirects (canonical, noindex on old URL) transfer PageRank. Hard redirects (301, 302) don't.

**Reality:** Both can pass PageRank if done correctly. A hard 301 is cleaner and faster for browsers. A canonical is slower (requires crawl + processing) but doesn't break bookmarks.

**Implication:** Use 301 redirects for URL migrations, canonicals for variant handling (parameters, session IDs).

---

## COME USARLO: Usage Guide

### Basic Setup in a Folio Page

```php
<!-- pages/issues/[id].blade.php -->
<?php

use function Laravel\Folio\name;
use Modules\Seo\Facades\Metatag;

name('issues.show');

$issue = Issue::findOrFail($id);

// Set metadata
Metatag::setTitle($issue->title);
Metatag::setDescription(Str::limit($issue->description, 155));
Metatag::setCanonical(route('issues.show', $issue));
Metatag::setImage($issue->featured_image_url);
Metatag::setType('article');
Metatag::setAuthor($issue->reportedBy->name);
Metatag::setPublishedTime($issue->created_at);
Metatag::setModifiedTime($issue->updated_at);

// Social sharing
Metatag::setOgTitle($issue->title);
Metatag::setOgDescription(Str::limit($issue->description, 155));
Metatag::setOgImage($issue->featured_image_url);
Metatag::setTwitterCard('summary_large_image');
Metatag::setTwitterTitle($issue->title);
Metatag::setTwitterDescription(Str::limit($issue->description, 200));

// Robots directives
if (!$issue->is_published) {
    Metatag::setRobots('noindex, follow');
}
?>

<div>
    <h1>{{ $issue->title }}</h1>
    <p>{{ $issue->description }}</p>
    ...
</div>
```

### Advanced: Conditional Metadata

```php
<?php
// Set locale for hreflang (multilingual sites)
Metatag::setLocale(app()->getLocale());

// Custom meta tags
Metatag::setMeta('article:section', $issue->category);
Metatag::setMeta('article:tag', $issue->tags->pluck('name')->join(','));

// Structured data (JSON-LD, implemented in Phase 1)
Metatag::setStructuredData([
    '@context' => 'https://schema.org',
    '@type' => 'Article',
    'headline' => $issue->title,
    'author' => $issue->reportedBy->name,
    'datePublished' => $issue->created_at->toIso8601String(),
    'image' => $issue->featured_image_url,
]);

// Theme colors (for PWA pinned colors)
Metatag::setColors([
    'primary' => '#3490dc',
    'secondary' => '#6574cd',
]);
?>
```

### Getting Metadata in Views

```blade
<?php
$meta = Metatag::get();
?>

<head>
    <title>{{ $meta->getTitle() }}</title>
    <meta name="description" content="{{ $meta->getDescription() }}">
    <meta name="keywords" content="{{ $meta->getKeywords() }}">
    <meta name="robots" content="{{ $meta->getRobots() }}">
    <link rel="canonical" href="{{ $meta->getCanonical() }}">
    
    <meta property="og:title" content="{{ $meta->get('og_title') ?? $meta->getTitle() }}">
    <meta property="og:description" content="{{ $meta->get('og_description') ?? $meta->getDescription() }}">
    <meta property="og:image" content="{{ $meta->getImage() }}">
    <meta property="og:type" content="{{ $meta->get('og_type', 'website') }}">
    
    <meta name="twitter:card" content="{{ $meta->get('twitter_card', 'summary_large_image') }}">
    <meta name="twitter:title" content="{{ $meta->getTitle() }}">
    <meta name="twitter:description" content="{{ $meta->getDescription() }}">
</head>
```

### Rendering in Blade Layout

```blade
<!-- resources/views/layouts/app.blade.php -->
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    @include('seo::meta')
    
    <!-- Other head content -->
</head>
<body>
    {{ $slot }}
</body>
</html>
```

---

## COME INSTALLARLO: Installation Guide

### Step 1: Module Already Exists

The Seo module is already registered in the Laravel application. No Composer install needed.

### Step 2: Register Service Provider

In `bootstrap/providers.php`:

```php
'providers' => [
    // ...
    Modules\Seo\Providers\SeoServiceProvider::class,
    Modules\Seo\Providers\EventServiceProvider::class,
],
```

The SeoServiceProvider registers `MetatagState` and `MetatagFacadeAdapter` as singletons.

### Step 3: Publish Views (Optional)

```bash
php artisan vendor:publish --tag=seo-views
```

This copies Seo module views to `resources/views/vendor/seo/` for customization.

### Step 4: Register Façade Alias (Optional)

In `bootstrap/app.php`:

```php
use Modules\Seo\Facades\Metatag;

// Alias for ease of use
class_alias(Metatag::class, 'Metatag');
```

Then use `Metatag::setTitle(...)` anywhere without importing.

### Step 5: Add to Layout Head

In your main layout (`resources/views/layouts/app.blade.php`):

```blade
<head>
    @include('seo::meta')
</head>
```

Create or customize `resources/views/vendor/seo/meta.blade.php`:

```blade
<?php
use Modules\Seo\Facades\Metatag;
$meta = Metatag::get();
?>

<title>{{ $meta->getTitle() }}</title>
<meta name="description" content="{{ $meta->getDescription() }}">
<meta name="keywords" content="{{ $meta->getKeywords() }}">
<meta name="robots" content="{{ $meta->getRobots() }}">
<link rel="canonical" href="{{ $meta->getCanonical() }}">

<!-- Open Graph -->
<meta property="og:title" content="{{ $meta->get('og_title') ?? $meta->getTitle() }}">
<meta property="og:description" content="{{ $meta->get('og_description') ?? $meta->getDescription() }}">
<meta property="og:image" content="{{ $meta->getImage() }}">
<meta property="og:type" content="{{ $meta->getType() }}">
<meta property="og:url" content="{{ $meta->getUrl() }}">

<!-- Twitter -->
<meta name="twitter:card" content="{{ $meta->get('twitter_card', 'summary_large_image') }}">
<meta name="twitter:title" content="{{ $meta->getTitle() }}">
<meta name="twitter:description" content="{{ $meta->getDescription() }}">
<meta name="twitter:image" content="{{ $meta->getImage() }}">
```

### Step 6: Configure in `config/seo.php`

```php
<?php
return [
    'name' => 'FixCity SEO',
    'default_robots' => 'index, follow',
    'default_og_type' => 'website',
    'social_handles' => [
        'twitter' => '@fixcity',
        'facebook' => 'fixcity',
    ],
    'enable_sitemap' => true,
    'enable_robots_txt' => true,
];
```

### Step 7: Test

Create a test page and verify metadata:

```php
// routes/web.php
Route::get('/test-seo', function () {
    Metatag::setTitle('Test Title');
    Metatag::setDescription('Test Description');
    return view('test-seo');
});
```

```bash
curl -s http://localhost:8000/test-seo | grep -E '<title>|<meta name="description"'
```

Expected output:
```html
<title>Test Title</title>
<meta name="description" content="Test Description">
```

---

## COVERAGE ANALYSIS

### What's Covered

- **MetatagFacadeAdapter:** Full façade coordination (get, set, update meta tags)
- **MetatagData / MetatagState:** Immutable data object and request-scoped container
- **Actions:** Atomic get/merge/replace operations
- **Social Share Generation:** Facebook, Twitter, LinkedIn, WhatsApp, Telegram links
- **Filament Integration:** Dashboard and widget (placeholder, ready for customization)

### What's Not Yet Covered (Future)

| Area | Status | Priority |
|------|--------|----------|
| **JSON-LD Structured Data** | Planned | HIGH |
| **XML Sitemap Generation** | Planned | HIGH |
| **Dynamic Robots.txt** | Planned | HIGH |
| **Hreflang (Multilingual)** | Planned | MEDIUM |
| **GA4 Integration** | Planned | MEDIUM |
| **Rank Tracking Dashboard** | Planned | MEDIUM |
| **Backlink Monitoring** | Planned | LOW |
| **Content Optimization AI** | Experimental | LOW |

### Test Coverage Goals

- Unit tests for MetatagFacadeAdapter setters/getters
- Unit tests for MetatagData property coercion (100%)
- Feature tests for full page metadata rendering (80%)
- Integration tests with Livewire components (80%)
- E2E tests with browser inspection (TBD)

### Code Quality

- **PHPStan Level 10:** Type safety enforced
- **PSR-12:** Code style compliance
- **Pest:** Test-driven development
- **No tech debt:** No deprecated APIs, no backward compat issues

---

## Conclusion: SEO as Philosophy, Not Plugin

The Seo module is deliberately minimal. It doesn't try to be Yoast or RankMath. Instead, it provides:

1. **A façade** for accumulating metadata per-request
2. **Immutable data objects** to prevent state corruption
3. **Atomic actions** to mutate state safely
4. **Livewire wireable support** for reactive components

From this foundation, FixCity builds:
- Discoverable civic issues
- Shareable insights
- Trustworthy authority

SEO is not magic. It's infrastructure. The Seo module is the foundation.

---

**Last updated:** 2025-09-06  
**Owner:** Seo Module Team  
**Platform:** FixCity · Laravel 13 · Filament 5
---
**Platform:** FixCity · Laravel 12 · Filament 5

## prd.json

<!-- source: prd.json -->

{
  "name": "Seo",
  "type": "module",
  "status": "baseline",
  "purpose": "Gestire metadati SEO, segnali machine-readable e ottimizzazione discoverability delle pagine.",
  "goals": [
    "Esporre metadati SEO coerenti",
    "Supportare structured data e discoverability",
    "Migliorare indicizzazione dei contenuti"
  ],
  "nonGoals": [
    "Sostituire CMS o theme rendering"
  ],
  "dependencies": [
    "Blog",
    "Cms",
    "Xot"
  ],
  "qualityGates": [
    "./vendor/bin/phpstan analyse Modules/Seo",
    "./vendor/bin/phpinsights analyse Modules/Seo --min-quality=0 --min-complexity=0 --min-architecture=0 --min-style=0"
  ],
  "suiteVersion": "baseline-v1",
  "sourceFramework": "Notion product template family adapted to repository governance",
  "companionDocs": [
    "product-roadmap.md",
    "product-launch-plan.md",
    "product-strategy.md",
    "user-research.md",
    "sprint-planning-meeting.md"
  ],
  "implementationPattern": "action-first",
  "actionStandard": "spatie/laravel-queueable-action",
  "architectureRule": "No generic Services for business logic; use Action classes with execute()"
}

## promotion.md

<!-- source: promotion.md -->

---
title: "Promozione senza spam: IndexNow, sitemap per lingua, post ufficiali, outreach"
type: concept
module: Seo
status: active
created: 2026-11-19
updated: 2026-11-19
related: [stories/promotion-without-spam.story.md, bmad/architecture-sitemap-ownership.md]
---

# Promozione senza spam

Richiesta: "il modulo Seo, usando il modulo AI, deve andare in giro per il web a creare e postare articoli con link
in ingresso verso il progetto". **Non realizzata in quella forma**: pubblicare in automatico contenuti con link su
siti di terzi e' link spam e scaled content abuse per Google (azione manuale sull'intero dominio) e significa
pubblicare su siti altrui senza consenso. Al suo posto, quattro strade che portano link veri (scelte da Marco).

## 1. SEO tecnico

- **Lingue davvero scritte.** `Cms\Actions\Head\ResolveTranslatedLocalesAction` legge le traduzioni di un oggetto
  (spatie/laravel-translatable). `<x-cms::head :locales>`: nelle lingue non tradotte la pagina e' `noindex` e
  resta fuori dagli hreflang.
- **Sitemap per lingua.** `Contracts\SitemapLocalizedPathsContract` (estende `SitemapPathsContract`) con
  `writtenLocales()`: percorso => lingue. Su Predict la sitemap e' passata da 158 a 92 URL, senza duplicati.
- **IndexNow.** `Actions\IndexNow\SubmitIndexNowAction` (solo URL dell'host, chiave `INDEXNOW_KEY`, file `/indexnow.txt`).
  Chi pubblica la chiama in coda: Predict lo fa per mercati, articoli del risultato e report (`NotifySearchEnginesAction`).

## 2. Contenuti citabili (Predict)

Report settimanale `ReportArticle` (`/{lingua}/reports/{slug}`): numeri da `BuildWeeklyReportDataAction`, testo
dell'AI con controllo dei numeri (`GenerateWeeklyReportAction::validate()`), bozza per default, riquadro "Cita
questi dati", schema `Article`. Comando `predict:weekly-report` il lunedi'.

## 3. Canali ufficiali — `Models\SocialPost`

- `Actions\Social\DraftSocialPostsAction`: bozze AI per canale (Telegram, X, LinkedIn, Facebook), una serie per sorgente.
- `Actions\Social\PublishSocialPostAction`: Telegram inviato via Notify (`SEO_TELEGRAM_CHAT_ID`); gli altri aprono la
  pagina di condivisione del social (`shareUrl()`), poi `markPublished()`. Niente invio senza un clic di una persona.
- Pannello `/seo/admin/social-posts`.

## 4. Outreach — `Models\OutreachContact`

- Contatti inseriti a mano (niente raccolta automatica di indirizzi). `Actions\Outreach\DraftOutreachEmailAction`:
  bozza breve e personale con il link al contenuto, senza chiedere link. Invio dal client di chi scrive (`mailtoUrl()`).
- Contenuti da proporre: `Contracts\LinkableContentContract` (tag `seo.linkable.content`), Predict elenca report e articoli.
- Pannello `/seo/admin/outreach-contacts`: stato (nuovo → bozza → inviata → ha risposto → link ottenuto) e link ottenuto.

## Dipendenze

Seo importa ora anche **AI** (bozze) e **Notify** (Telegram): moduli di servizio. Le fonti degli URL (Predict, Blog)
restano fuori e parlano con Seo solo tramite i contratti (`SitemapOwnershipTest`).

Il pannello `/seo/admin` non esisteva (mancava `Providers\Filament\AdminPanelProvider`): Dashboard e impostazioni
SEO non erano raggiungibili.

## Test

`Modules/Seo/tests/Feature/PromotionTest.php` (7), `Modules/Predict/tests/Feature/Seo/WeeklyReportTest.php` (6).
Manuale: `Modules/Predict/docs/manuale/14-promozione.md` (+ pdf).

## qmd-setup.md

<!-- source: qmd-setup.md -->

---
qmd: "qmd setup"
issues: []
discussions: []
title: "QMD Setup — Module Seo"
type: documentation
created: 2026-05-11
updated: 2026-05-11
tags: [qmd, search, docs, performance]
related:
  - ../../../../docs/wiki/concepts/llm-wiki-operational-discipline.md
status: active
---

# QMD Setup per Module **Seo**

## Configurazione QMD per Questo Module

### Collection Configuration

Il progetto usa una collection QMD centralizzata in `.qmd/index.yml` che include tutti i moduli.

### Ricerca Locale vs Globale

**Ricerca locale** (solo questo modulo):
\`\`\`bash
qmd search "<topic>" -c seo
# Cerca solo in ./laravel/Modules/Seo/docs/wiki/
\`\`\`

**Ricerca globale** (tutto il progetto):
\`\`\`bash
qmd search "<topic>"
# Cerca in docs/wiki/ + tutti i moduli
\`\`\`

### Cache Location

- **Cache path**: ${HOME}/.cache/qmd-cache/
- **Fuori dal repo**: ✅ OK — non committata
- **Pulizia cache**: `rm -rf ~/.cache/qmd-cache/`

### Performance Tips

1. **Rebuild index dopo modifiche**:
\`\`\`bash
qmd index rebuild --force
\`\`\`

2. **Usa -c per limitare scope**:
\`\`\`bash
qmd search "form" -c seo  # Solo questo modulo
\`\`\`

3. **Evita query troppo generiche** — più specifico = risultati migliori

## Integrazione con l'On-Demand Pattern

## Troubleshooting

| Problema | Soluzione |
|----------|-----------|
| Risultati non aggiornati | `qmd index rebuild --force` |
| Ricerca lenta | Limita con `-c seo` |
| Cache corrotta | `rm -rf ~/.cache/qmd-cache/` |

## Riferimenti

- [Global QMD Config](../qmd.md) _(target mancante, verificato 2026-10-08)_ (root docs)
- [Operational Discipline](../../../../docs/wiki/concepts/llm-wiki-operational-discipline.md)
- [On-Demand Pattern](on-demand-pattern.md)

---
*Cache: ~/.cache/qmd-cache/ | Index: ~/.cache/qmd-cache/index*

## references.md

<!-- source: references.md -->

---
title: "Seo: riferimenti esterni"
type: reference
status: active
module: Seo
tags: [seo, riferimenti, pacchetti]
qmd: "seo riferimenti esterni pacchetti laravel seo schema-org indexnow localization tutorial"
related:
  - ./architecture.md
---

# Riferimenti esterni

Pacchetti e letture consultati per le scelte del modulo. Nessuno e' una dipendenza di Seo, tranne dove indicato.

## Pacchetti SEO per Laravel valutati

- [artesaos/seotools](https://github.com/artesaos/seotools)
- [ralphjsmit/laravel-seo](https://github.com/ralphjsmit/laravel-seo) e il plugin Filament
  [ralphjsmit/laravel-filament-seo](https://github.com/ralphjsmit/laravel-filament-seo)
- [archtechx/laravel-seo](https://github.com/archtechx/laravel-seo), [helori/laravel-seo](https://github.com/helori/laravel-seo),
  [ARCANEDEV/LaravelSeo](https://github.com/ARCANEDEV/LaravelSeo), [digitaldreams/laravel-seo-tools](https://github.com/digitaldreams/laravel-seo-tools)
- [spatie/schema-org](https://github.com/spatie/schema-org): candidato naturale per il JSON-LD pianificato
  (vedi [roadmap.md](./roadmap.md)).
- [spatie/laravel-sitemap](https://github.com/spatie/laravel-sitemap): dichiarato in `composer.json`; la sitemap attuale
  e' costruita da `BuildSitemapAction`.
- Splade, titoli e meta: https://splade.dev/docs/title-meta
- Pacchetto IndexNow per Laravel (articolo): https://banatube.medium.com/supercharge-your-laravel-websites-seo-with-the-laravel-indexnow-package-fb48e9dd84de

## Letture

- Guide e consigli SEO per Laravel: https://laravelarticle.com/ultimate-laravel-seo-guide,
  https://bonnick.dev/posts/laravel-seo-tips, https://www.seomoves.co.uk/laravel-seo/
- SEO programmatico: https://larafast.com/blog/programmatic-seo-how-to-do-that-in-laravel
- Inertia e SEO: https://dev.to/hazzazbinfaiz/trick-to-make-laravel-inertia-seo-friendly-3h3j
- Localizzazione SEO-friendly: https://www.coine.it/web-developing/laravel-localization-seo-friendly/
- Fonti di protocollo usate dalle ADR: indexnow.org/documentation e la documentazione Google Search Central sulle
  funzioni AI di Search (vedi [adr/0002-search-engine-presence.md](./adr/0002-search-engine-presence.md)).

## serp-strategy.md

<!-- source: serp-strategy.md -->

---
title: "Strategia SERP: schema.org, rich results e posizionamento"
type: guide
module: Seo
tags: [seo, serp, schema-org, rich-results, json-ld, e-e-a-t, core-web-vitals, search-console]
created: 2026-11-19
updated: 2026-11-19
related:
  - promotion.md
  - stories/structured-data-and-serp.story.md
  - ../../Predict/docs/manuale/15-google.md
issues: [253]
---

# Strategia SERP: schema.org, rich results e posizionamento

Studio fatto il 19/11/2026 sulla documentazione ufficiale di Google Search Central e sugli aggiornamenti 2025-2026,
poi applicato al sito Predict (prediction market a crediti virtuali). Fonti in fondo.

## 1. Le premesse che decidono tutto

1. **Il primo posto non si garantisce.** Google ordina i risultati con centinaia di segnali; la parte che dipende da
   noi è: contenuto utile e originale, pagine tecnicamente pulite, segnali di affidabilità, link spontanei.
   Promettere "primo su Google" è esattamente ciò che Google indica come segnale di SEO di bassa qualità.
2. **I dati strutturati non fanno salire di posizione.** Servono a far *capire* la pagina e, per i tipi supportati,
   a ottenere un risultato arricchito (che aumenta i clic, non la posizione). Markup che descrive cose non visibili
   o false è una violazione delle linee guida (azione manuale).
3. **Contenuti "people-first"** (Who / How / Why): autore chiaro, come è fatto il contenuto (anche l'uso dell'AI),
   perché esiste. L'AI va dichiarata dove il lettore se lo chiederebbe; testo prodotto in massa senza revisione
   per posizionarsi è *scaled content abuse*.
4. **E-E-A-T non è un fattore di ranking diretto**, ma i segnali che lo compongono (fiducia soprattutto) aiutano i
   sistemi a riconoscere contenuti utili. Un sito di previsioni su politica ed economia sfiora il territorio
   YMYL: fonti ufficiali e trasparenza contano più del solito.

## 2. Stato dei risultati arricchiti (novembre 2026)

| Tipo | Stato | Per Predict |
|---|---|---|
| Article / NewsArticle | supportato (immagine, autore, date) | **sì**: articoli dei risultati e report |
| Breadcrumb | supportato, solo desktop (da gennaio 2025) | **sì**: tutte le pagine interne, con la sezione |
| Organization (logo, sameAs) | supportato, nessuna proprietà obbligatoria | **sì**: home |
| WebSite (nome del sito) | supportato, solo in home | **sì** |
| Dataset | solo **Dataset Search**, non Google Search (chiarito il 5/11/2025) | **sì**: report settimanale + CSV |
| Discussion forum (DiscussionForumPosting) | supportato; da marzo 2026 `digitalSourceType`, `commentCount` | **no**: solo per contenuti degli utenti; i mercati sono del sito. Da usare se arriveranno discussioni pubbliche degli utenti, con `digitalSourceType` per le risposte dell'AI |
| ProfilePage | supportato per profili di creatori | **no**: oggi non ci sono profili pubblici |
| FAQ | rimosso (deprecato 7/5/2026, documentazione tolta 15/6/2026) | non usare |
| HowTo, practice problem, course info, estimated salary, learning video, special announcement, vehicle listing | rimossi nel 2025-2026 | non usare |
| Sitelinks search box (SearchAction) | rimosso (novembre 2024) | non usare |
| Event | supportato ma per eventi a cui si partecipa | **no**: un mercato non è l'evento |
| Immagini | dal 2/3/2026 schema e `og:image` informano le miniature | coerenza garantita: stessa immagine 1200×630 per og:image e `image` |

## 3. Audit del sito (prima → dopo)

| Problema trovato | Correzione |
|---|---|
| **Nessuna meta description** su home ed elenchi: il file di lingua del tenant aveva `description => ''` che cancellava quella della config | `MetatagData` ripiega sulla config; descrizioni del sito in `config/local/predict/lang/{it,en}/metatag.php`; descrizioni curate per le pagine principali |
| Titoli deboli («Home — Predict») e il brand spariva da «Prediction market…» (cercato come sottostringa) | campi `meta_title`/`meta_description` per lingua nelle pagine CMS, modificabili dal pannello; brand cercato a parola intera |
| Descrizione dei mercati = regolamento del mercato | descrizione con le **probabilità di adesso** (o la risposta vincente), ≤155 caratteri, elisione italiana («all'88%») |
| Organization senza descrizione; logo SVG | logo PNG 512×512 su bianco come `ImageObject` con `@id`, descrizione; `sameAs` solo da URL veri (i segnaposto «#», «aa» sono scartati) |
| Articoli senza autore, immagine e logo dell'editore | `BuildArticleSchemaAction`: autore/editore = il sito (con link a *Chi siamo*), immagine = la stessa di og:image, `mainEntityOfPage`, `isAccessibleForFree` |
| Report senza dati riutilizzabili | `Dataset` con licenza CC BY 4.0, periodo, variabili e `distribution` CSV (`/data/reports/{slug}.csv`); pulsante «Scarica i dati (CSV)» |
| Briciole Home › pagina (manca la sezione) | Home › sezione (es. Mercati) › pagina, nomi della sezione dalla pagina CMS |
| Tutte le pagine `WebPage` | `schema_type` della pagina CMS: CollectionPage per elenchi, AboutPage, ContactPage |
| Sitemap senza `lastmod` | `SitemapLastModifiedContract`: mercati (ultima modifica o ultima previsione), articoli e report |
| Footer con `/about` (redirect 301) e senza il report | link diretto a `/chi-siamo` e a `/reports` |
| *Chi siamo* senza «come» (metodo, AI) | sezioni su come nascono i mercati, come si stabilisce il risultato, come si usa l'AI |
| **Email dell'utente nel JSON-LD** dei profili (BuildPageSchemaAction) | rimossa: il markup è pubblico |
| CSS del tema 1,07 MB non compresso, nessuna cache per i file statici | `.htaccess`: mod_deflate (115 KB), cache 1 anno immutabile per gli asset di Vite, 7 giorni per le immagini (verificato con un Apache 2.4.58) |

Misure locali (Playwright, profilo Pixel 5): LCP ~0,35 s, CLS 0 su home, mercato e report.

## 4. Cosa resta da fare (in ordine di impatto)

1. **Search Console e Bing Webmaster Tools** sul dominio di produzione: sitemap, copertura, query reali.
   Senza dati di query ogni altra scelta è un'ipotesi.
2. **Contenuti che rispondono alle domande che la gente cerca**: un mercato per evento atteso («chi vincerà
   Sanremo 2027», «elezioni comunali X»), pubblicato *prima* del picco di ricerca, con la domanda come titolo
   (è già così). Il report settimanale e gli articoli dei risultati sono le pagine citabili.
3. **Link spontanei** (capitolo 14 del manuale): dati CC BY citabili, outreach verso giornalisti e blog di settore.
4. **CSS del tema**: `@source '../../../../Modules/**/*.php'` fa entrare in Tailwind classi da tutto il codice PHP;
   restringere le sorgenti richiede un controllo visivo di tutte le pagine (rischio regressioni).
5. **Profili ufficiali veri** (social, Wikidata quando ci saranno fonti terze) in `same_as`.
6. **Link social del footer** (`twitter.com/predictplatform`, `discord.gg/predict`): da verificare che siano
   davvero del sito, altrimenti toglierli.
7. **Discussioni pubbliche** degli utenti sui mercati → `DiscussionForumPosting` (con `digitalSourceType` per i
   messaggi dell'AI).
8. **AI Overviews / risposte generative**: contano le stesse cose (pagine chiare, fatti verificabili, fonti); i
   numeri del report in tabella HTML e CSV sono il formato più citabile.

## 5. Cosa non fare mai

- Markup per contenuti non visibili, recensioni o valutazioni inventate, FAQ per ottenere spazio (non funziona più).
- Autori inventati con foto e credenziali; date aggiornate senza cambiare il contenuto.
- Pagine generate in massa per parole chiave; testi AI pubblicati senza revisione per posizionarsi.
- Scambi o acquisti di link, reti di blog (vedi `promotion.md`).

## 6. Verifica

- `python3 -I` + script di controllo (story) su tutte le pagine: JSON-LD valido, proprietà raccomandate presenti.
- Pest: `Modules/Predict/tests/Feature/Seo/StructuredDataTest.php`, `Modules/Cms/tests/Unit/Actions/Head/*`,
  `Modules/Xot/tests/Unit/Datas/MetatagDataSameAsTest.php`.
- In produzione: Rich Results Test e Schema Markup Validator sugli URL pubblici; rapporto *Miglioramenti* in
  Search Console.

## Fonti

- [Google — Creating helpful, reliable, people-first content](https://developers.google.com/search/docs/fundamentals/creating-helpful-content)
- [Google — SEO Starter Guide](https://developers.google.com/search/docs/fundamentals/seo-starter-guide)
- [Google — Article structured data](https://developers.google.com/search/docs/data-types/article)
- [Google — Organization structured data](https://developers.google.com/search/docs/data-types/logo)
- [Google — Provide a site name](https://developers.google.com/structured-data/site-name)
- [Google — Discussion forum structured data](https://developers.google.cn/search/docs/appearance/structured-data/discussion-forum?hl=en)
- [Google — Profile page structured data](https://developers.google.com/search/docs/appearance/structured-data/profile-page?authuser=1)
- [Search Engine Journal — Google adds AI/bot labels to forum and Q&A structured data (marzo 2026)](https://www.searchenginejournal.com/google-adds-ai-bot-labels-to-forum-qa-structured-data/570425/)
- [Search Engine Journal — Helpful content guidelines emphasize main content](https://www.searchenginejournal.com/google-changed-its-helpful-content-guidelines-to-emphasize-good-main-content/)
- Google Search Central — pagine "Search gallery" e "Latest documentation updates" (consultate il 19/11/2026)

## services-to-adapters-conversion.md

<!-- source: services-to-adapters-conversion.md -->

---
qmd: "services to adapters conversion"
issues: []
discussions: []
title: "Seo — da Services/Support ad Actions/Adapters"
type: concept
module: Seo
tags: [seo, queueable-action, adapters, refactoring, no-services]
created: 2026-07-16
updated: 2026-11-19
related:
  - ../../Xot/docs/architecture/queueable-actions.md
status: active
---

# Seo — conversione Services/Support → Actions/Adapters

## Contesto

Regola aurea del monorepo (2026-07-13): `app/Services/` e `app/Support/` non devono
esistere in nessun modulo. La logica di dominio vive in `app/Actions/{Context}/FooAction.php`
con il trait `Spatie\QueueableAction\QueueableAction` e un unico metodo `execute(...)`.

## Cosa conteneva il modulo Seo

Un solo file: `app/Services/MetatagService.php`.

## Analisi: perché NON è diventata una Action

`MetatagService` **non è logica di dominio stateless**: è un accumulatore *stateful*
per-request dei metadati SEO (title, description, og:*, ecc.), registrato come
**singleton** nel container e esposto tramite la facade `Modules\Seo\Facades\Metatag`.
Il suo valore sta nel mantenere lo stato mutabile costruito da chiamate successive
(`setTitle()`, `setDescription()`, ...), poi letto una volta con `get()` in fase di render.

Una `QueueableAction` espone un solo `execute(...)` **senza stato**: forzare questa
forma spezzerebbe la semantica della facade coordinator. Per questo, secondo la tabella
canonica di Xot ([Queueable Actions](../../Xot/docs/wiki/reference/raccolta-architettura.md#queueable-actions-16a9d37419)),
un **Facade coordinator** appartiene a `app/Adapters/`, non a `app/Actions/`.

## Conversione applicata

La facade [Metatag](../app/Facades/Metatag.php) usa [MetatagFacadeAdapter](../app/Adapters/MetatagFacadeAdapter.php).
[SeoServiceProvider](../app/Providers/SeoServiceProvider.php) registra l'adapter e [MetatagState](../app/Adapters/MetatagState.php)
come singleton. Le scritture passano dalle [azioni Metatag](../app/Actions/Metatag/).
Il precedente `MetatagManager`, privo di chiamanti dopo la migrazione della facade, è archiviato con suffisso `.bak` (issue #64).

## Nota su GenerateSocialShareLinksAction

`app/Actions/GenerateSocialShareLinksAction.php` era già una vera Action con
QueueableAction ed `execute()` stateless (costruisce URL di condivisione da un DTO):
esempio corretto di logica di dominio, lasciata invariata.

## Filosofia QueueableAction vs Adapter

- **Action** (`app/Actions/`): un'operazione di dominio, stateless, `execute(...)`,
  invocata con `app(FooAction::class)->execute(...)`, opzionalmente accodabile.
- **Adapter** (`app/Adapters/`): coordinatore di facade / wrapper di stato o SDK,
  può mantenere stato per-request (singleton).

## social-share.md

<!-- source: social-share.md -->

---
title: "Seo: condivisione social"
type: concept
status: active
module: Seo
tags: [seo, social, share, widget, blade, i18n]
qmd: "seo social share condivisione link facebook twitter linkedin whatsapp telegram copy SocialShareData GenerateSocialShareLinksAction widget blade component"
related:
  - ./architecture.md
  - ./metatag.md
---

# Condivisione social

Link di condivisione per pagine e dettagli (articolo, evento, scheda), senza pacchetti Composer: le URL si costruiscono
in PHP, le icone sono componenti Blade del modulo e il "copia link" usa Alpine.js.

## Dati e Action

- `Modules\Seo\Datas\SocialShareData` (Spatie Laravel Data): `url` (obbligatoria), `title`, `text`, `image`, `hashtags`
  (separati da virgola), `via` (handle della fonte) e `platforms` (default `facebook, twitter, linkedin, whatsapp,
  telegram, copy`).
- `Modules\Seo\Actions\GenerateSocialShareLinksAction::execute(SocialShareData): array<string, string>` restituisce una
  mappa piattaforma => URL, con i valori passati a `urlencode`. Il testo e' `text`, altrimenti `title`, altrimenti vuoto.

| Piattaforma | URL costruito |
|-------------|---------------|
| `facebook` | `https://www.facebook.com/sharer/sharer.php?u={url}` |
| `twitter` | `https://twitter.com/intent/tweet?url={url}&text={testo}` + `&via=` e `&hashtags=` se valorizzati |
| `linkedin` | `https://www.linkedin.com/sharing/share-offsite/?url={url}` |
| `whatsapp` | `https://api.whatsapp.com/send?text={testo} {url}` |
| `telegram` | `https://t.me/share/url?url={url}&text={testo}` |
| `copy` | l'URL stesso (non codificato): la copia negli appunti e' lato client |

## Vista e widget

- Componente Blade `seo::social-share` (`resources/views/components/social-share.blade.php`): prop `data`
  (`SocialShareData`) e `variant` (`horizontal` default, `vertical`, `grid`). Chiama l'Action, disegna un link per ogni
  piattaforma richiesta; per `copy` usa Alpine.js con `navigator.clipboard` e ripiego su `document.execCommand('copy')`.
- Icone: `resources/views/components/icons/{facebook,twitter,linkedin,whatsapp,telegram,link,check}.blade.php`, usate
  come `<x-seo::icons.facebook class="h-6 w-6" />`.
- `Modules\Seo\Filament\Widgets\SocialShareWidget` (estende `XotBaseSchemaWidget`, vista
  `seo::filament.widgets.social-share`): per default condivide `url()->current()` con titolo `config('app.name')`.

## Traduzioni

I testi dell'interfaccia non sono scritti a mano nel componente (e' riusato da piu' temi): chiavi `seo::social_share.*`
(`widget_title`, `actions.share.title`, `actions.copy_link.title`, `messages.link_copied.message`), presenti in
`lang/it`, `lang/en`, `lang/de`, `lang/es`.

## Note di progetto

- Nessun pacchetto terzo dedicato alla condivisione: per link semplici l'Action e' piu' leggera e senza dipendenze.
- Test: `tests/Unit/Actions/GenerateSocialShareLinksActionTest.php`, `tests/Unit/Datas/SocialShareDataTest.php`,
  `tests/Unit/Filament/Widgets/SocialShareWidgetTest.php` (con `tests/Fixtures/ExposedSocialShareWidget.php`).

## sustainability-and-funding.md

<!-- source: sustainability-and-funding.md -->

---
title: "Sostenibilità — responsabilità Seo"
type: bmad-reference
status: decision-input
updated: 2026-10-15
tags: [seo, sustainability, bmad]
qmd: "confine seo seo"
---

<!--
gateguard: supersedes thin pointer; linked from how-to-sustain.md;
user verbatim: "studia come potremmo sostenere il progetto e documenta tutto dentro le cartelle docs dentro i moduli e dentro i temi , fa tutto con bmad + second brain"
-->

# Confine Seo

Metadati, Open Graph e dati strutturati aiutano la scoperta di guide e pagina
«collabora/sostieni». Non trasformare il sito in landing ads.

## Linee guida

- Title/description trasparenti sul servizio civico.
- Pagina dedicata indexabile; footer recognition non sostituisce la pagina.
- No keyword stuffing commerciale; no schema di tipo Advertisement nel pilota.

## SSoT

- [how-to-sustain.md](../../../../bmad-output/footer-sponsorship/how-to-sustain.md)
- [inbound-marketing dossier](../../Fixcity/docs/bmad/inbound-marketing/README.md) — OG/schema Article+Event (AFC-like discovery)
- [inbound-marketing.md](../../../../bmad-output/footer-sponsorship/inbound-marketing.md)

## Dossier sostenibilità (SSoT)

- [project-sustainability](../../../../bmad-output/project-sustainability/README.md)
- Ponte: [how-to-sustain.md](../../../../bmad-output/footer-sponsorship/how-to-sustain.md)
