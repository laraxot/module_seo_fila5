# wiki/01-fondazione-bmad-second-brain.md - wiki canonical Seo (BMAD + second brain)

29 sorgenti consolidate lossless 2026-12-29: contenuti integrali sotto heading con path originale; duplicati esatti sha256 citati senza ripetere il corpo. Backup bundle+tar fuori repo sul server Ploi.

## 00-index.md

<!-- source: 00-index.md -->

---
title: "Seo: mappa dei file della documentazione"
type: index
status: active
module: Seo
tags: [seo, indice]
qmd: "seo indice documentazione mappa pagine adr contracts stories"
---

# Seo: mappa dei file della documentazione

Una riga per file. Il modulo presenta se stesso in [README.md](./README.md); l'indice per funzione e' [index.md](./index.md).

## Pagine di riferimento

- [README.md](./README.md): cosa fa il modulo, tabella delle funzioni, comandi di qualita'.
- [architecture.md](./architecture.md): confini del modulo, livelli di `app/`, regole di costruzione, redirect canonico.
- [metatag.md](./metatag.md): facade `Metatag`, adapter, stato per richiesta, `MetatagData` e `MetatagDataContract`.
- [services-to-adapters-conversion.md](./services-to-adapters-conversion.md): da `MetatagService` alla facade con adapter.
- [social-share.md](./social-share.md): link di condivisione, componente Blade, widget, traduzioni.
- [promotion.md](./promotion.md): post per i canali ufficiali e outreach, bozze scritte dall'AI e approvate a mano.
- [configuration.md](./configuration.md): `SeoConfigData`, alias di pagina, chiave IndexNow, rotte, comandi artisan.
- [testing-and-quality.md](./testing-and-quality.md): gate, mappa dei test, cause radice chiuse per PHPStan livello max.
- [roadmap.md](./roadmap.md): cosa esiste oggi e cosa e' solo pianificato (JSON-LD di dettaglio, analytics).
- [references.md](./references.md): pacchetti e letture esterne consultati.
- [qmd-setup.md](./qmd-setup.md): ricerca locale nei docs con QMD.

## Decisioni (`adr/`)

- [adr/README.md](./adr/README.md): indice delle decisioni del modulo.
- [adr/0001-robots-disallow-subset-of-head-noindex.md](./adr/0001-robots-disallow-subset-of-head-noindex.md): `Disallow` di `robots.txt` sottoinsieme del `noindex` del `<head>`.
- [adr/0002-search-engine-presence.md](./adr/0002-search-engine-presence.md): presenza nei motori, IndexNow, nessun file "per l'AI", sameAs.
- [adr/0003-sitemap-built-in-seo-fed-by-tagged-sources.md](./adr/0003-sitemap-built-in-seo-fed-by-tagged-sources.md): la sitemap la costruisce solo Seo, alimentata da sorgenti col tag `seo.sitemap.paths`.
- [adr/0004-search-for-agents-endpoint.md](./adr/0004-search-for-agents-endpoint.md): ricerca per gli agenti AI su `/.well-known/search`.

## Contratti (`contracts/`)

- [contracts/README.md](./contracts/README.md): cosa promettono le Action che parlano con l'esterno.
- [contracts/build-sitemap-action.md](./contracts/build-sitemap-action.md): `sitemap.xml`.
- [contracts/build-robots-txt-action.md](./contracts/build-robots-txt-action.md): `robots.txt`.
- [contracts/submit-index-now-action.md](./contracts/submit-index-now-action.md): invio delle URL a IndexNow.
- [contracts/serve-index-now-key-action.md](./contracts/serve-index-now-key-action.md): file pubblico della chiave `/{chiave}.txt`.
- [contracts/search-site-for-agents-action.md](./contracts/search-site-for-agents-action.md): ricerca per gli agenti.

## Story (`stories/`)

Numerate per modulo (`NNNN-titolo.story.md`, Xot ADR 0040); elenco completo nella cartella [stories/](./stories/).

- [stories/0003-phpstan-cleanup-seo.story.md](./stories/0003-phpstan-cleanup-seo.story.md) e le [note di sviluppo](./stories/0003-phpstan-cleanup-seo.dev.md): pulizia PHPStan.
- [stories/0005-services-to-actions-seo.story.md](./stories/0005-services-to-actions-seo.story.md): conversione di `MetatagService` in Adapter e Action.
- [stories/0006-fo-audit-seo-path-aliases-fixcity.story.md](./stories/0006-fo-audit-seo-path-aliases-fixcity.story.md): audit del front office e alias di pagina.
- [stories/0007-audit-qualita.story.md](./stories/0007-audit-qualita.story.md): audit di qualita' del modulo.
- [stories/0004-docs-organization-pilot.story.md](./stories/0004-docs-organization-pilot.story.md): pilota di riorganizzazione dei docs.

## bmad-brainstorming.md

<!-- source: bmad-brainstorming.md -->

---
title: "BMAD Brainstorming — Seo"
type: bmad-brainstorming
status: synthesized
module: Seo
track: quick-flow
created: 2026-10-16
updated: 2026-10-16
tags: [bmad, brainstorming, scamper, starbursting, second-brain, seo]
qmd: "bmad brainstorming seo perche insight rischi"
related:
  - ./bmad/bmad-dossier.md
  - ./bmad-planning.md
  - ./bmad/filament-blueprint.md
---

# Domanda guida

Qual e la matrice di esclusione minima che impedisce fughe SEO di pratiche private?

## 5 Whys (sintesi)

1. L'utente sente frizione o opacita sul valore di **Seo**.
2. La frizione nasce da confini poco chiari tra owner e consumer.
3. I confini si offuscano quando UI, persistenza e policy vivono nello stesso file "comodo".
4. Senza contratto, ogni fix locale crea una seconda verita.
5. Serve planning BMAD + blueprint Filament + docs owner come unica memoria operativa.

## Starbursting

- **Chi:** SEO editor, crawler, guest
- **Cosa:** Rendere scopribili i contenuti pubblici comunali senza esporre ticket privati.
- **Quando:** a ogni incremento che tocca questo owner; decisioni in decision-log.
- **Dove:** `laravel/Modules/Seo/docs/` (+ `docs/bmad/`).
- **Perché:** parallelismo sicuro, DRY, auditabilita, nessun `bmad-output/`.
- **Come:** track `quick-flow` -> planning -> (architecture/UX se serve) -> stories ready-for-dev.

## SCAMPER

| Leva | Idea | Impatto | Fattibilita |
|---|---|---:|---:|
| Substitute | Servizi ad-hoc -> Actions + XotBase Filament in Seo | H | H |
| Combine | Planning BMAD + second brain docs owner + blueprint Filament | H | H |
| Adapt | Pattern Fixcity (policy, ledger, tenant) dove il modulo tocca dati civici | H | M |
| Modify | Ridurre superficie API pubblica ai contratti consumer | H | M |
| Eliminate | Duplicazioni di verita (second store, Livewire legacy, Controllers) | H | H |
| Reverse | Progettare dai failure mode privacy/authz prima delle feature | H | H |

## Reverse brainstorming — come romperlo

- Copiare planning Ticket in questo owner (gia successo: stub da correggere).
- Mettere business rules nel tema o Controllers.
- Inventare store paralleli (es. timeline duplicata).
- Estendere Filament core invece di `XotBase*`.
- Scrivere docs in `bmad-output/`.

## Insight selezionati

1. Lo scopo di **Seo** e: Rendere scopribili i contenuti pubblici comunali senza esporre ticket privati.
2. Tutto cio che e in **Out** va linkato all'owner vero, non reimplementato.
3. Filament e chrome/admin o widget FO montato: non e il dominio.
4. Il second brain vive accanto al codice owner; QMD trova, non possiede.

## Prossimo step BMAD

Vedi [bmad-planning.md](./bmad-planning.md) — eseguire la Wave 1 e aggiornare il decision-log owner.

## bmad-planning.md

<!-- source: bmad-planning.md -->

---
title: "BMAD Planning — Seo"
type: bmad-planning
status: active
module: Seo
track: quick-flow
created: 2026-10-16
updated: 2026-10-16
tags: [bmad, planning, second-brain, filament-blueprint, seo]
qmd: "bmad planning seo scopo onde filament"
related:
  - ./bmad/bmad-dossier.md
  - ./bmad-brainstorming.md
  - ./bmad/filament-blueprint.md
---

# Obiettivo

Rendere scopribili i contenuti pubblici comunali senza esporre ticket privati.

## Perché questo owner

- **Utenti:** SEO editor, crawler, guest
- **Track BMAD:** `quick-flow`
- **Religione:** Actions + Folio/Volt/Filament `XotBase*`; mai Controllers; docs solo in questo `docs/` (mai `bmad-output/`).

## Scope

### In
- metadata contract
- canonical/sitemap
- social preview
- esclusione privati

### Out
- indicizzare pending/ticket privati
- ownership copy editoriale Blog

## Onde di delivery

| Wave | Deliverable | Owner |
|---|---|---|
| 1 | Canonical locale/tenant | Seo |
| 2 | Sitemap freshness Blog/Cms | Seo + Blog/Cms |
| 3 | Exclusion matrix privacy | Seo + Fixcity |

## Filament blueprint

Resource/widget di competenza:

- (nessuna Resource Filament in questo owner)

Dettaglio contratto: [filament-blueprint.md](./bmad/filament-blueprint.md).

## Second brain

- Costituzione sintetica: questo file + brainstorming gemello.
- Decisioni durature -> `docs/bmad/decision-log.md` (o dossier topic se gia esiste).
- QMD: indicizzare titoli/qmd; ownership resta nel modulo/tema.

## Definition of Done (planning)

- [ ] Scope in/out condiviso e non contraddetto dal codice owner
- [ ] Onde senza dipendenze circolari cross-owner
- [ ] Blueprint Filament aggiornato (o esplicitamente N/A)
- [ ] Link bidirezionali ai dossier/topic gia esistenti
- [ ] Nessun artefatto in `bmad-output/`

## bmad-remaining-work.md

<!-- source: bmad-remaining-work.md -->

---
title: "Seo Module — BMAD Stories & Remaining Work"
type: concept
sources: ["../../AGENTS.md"]
confidence: medium
created: 2026-10-26
updated: 2026-10-26
tags: [bmad, seo, module, stories, remaining-work]
related:
  - ../../docs/second-brain/project/bmad-architecture.md
status: draft
qmd: "seo module   bmad stories & remaining work seo"
---

# Seo Module — BMAD Stories & Remaining Work

## Module Overview
The SEO module provides search engine optimization and meta tag management.

## Remaining Work
1. PHPStan Zero Verification ✅
2. Meta Tag Integration — Verify SEO integration with modules
3. Module Documentation 📋
4. Test Coverage 📋
5. BMAD Stories 📋

## Next Actions
- Create module-specific story files
- Verify contracts pass PHPStan level 10
- Add gate files

## bmad/architecture-sitemap-completeness.md

<!-- source: bmad/architecture-sitemap-completeness.md -->

---
title: "BMAD Architecture — Completamento sitemap (ticket + blog + Folio generico)"
type: architecture
status: active
tags: [seo, sitemap, bmad, dcp-273, dcp-166]
related: [dcp-166-ricerca-interna-sitemap-canonical-e-hreflang.story.md, dcp-273-sitemap-con-le-pagine-di-dettaglio-di-blog-ed-eventi.story.md]
created: 2026-10-26
updated: 2026-10-26
qmd: "architettura seo"
---

# Architettura

## Problema
Se `/it/tickets/35` non appare in `sitemap.xml`, il motivo è **dato o runtime**, non architettura. L'architettura è corretta:
- `BuildSitemapAction` legge `SitemapPathsContract::TAG` (line 87-91)
- `FixcityServiceProvider` registra `ListPublicTicketPathsAction` (line 32)
- `BlogServiceProvider` registra `ListPublishedArticlePathsAction` (line 32)
- `ThemeArticleQueries` e `BuildPublicTicketsQueryAction` forniscono le stesse query delle pagine pubbliche

## Perché il routing Folio è nel tema (non nel modulo)

`pages/[container0]/[slug0]/index.blade.php` è nel tema Sixteen perché serve **tutti i contenuti** (blog, events, tickets, profile, services...). Il modulo Fixcity non possiede una blade propria; il suo modello (`Ticket`) viene risolto dinamicamente da `ResolvePageAction` tramite `container0_model_map`. Il tema è il proprietario della pagina shell.

## Decisioni architetturali documentate

- `architecture-sitemap-ownership.md`: `BuildSitemapAction` appartiene a Seo, non Fixcity
- `sitemap-ticket-folio-routing.md` (Fixcity docs): il dettaglio ticket usa il generico Folio
- `sitemap-blog-folio-routing.md` (Blog docs): il dettaglio blog usa il generico Folio
- `folio-generic-blade-ownership.md` (Theme docs): il generico `container0/slug0` è proprietà tema

## Milestones

1. Verifica data: `Ticket::find(35)` pubblico? `location` non null?
2. Verifica tag: `app()->tagged('seo.sitemap.paths')` include Fixcity/Blog?
3. Verifica test: `SeoLinksTest.php` passa?
4. Documenta: tutti i docs sopra creati

## bmad/architecture-sitemap-ownership.md

<!-- source: bmad/architecture-sitemap-ownership.md -->

---
title: "BuildSitemapAction dominio Seo — proprietà del modulo"
type: decision
tags: [seo, sitemap, architectural-decision]
status: active
related:
  - sitemap-report-management.md
  - ../../Fixcity/docs/wiki/concepts/sitemap-design-dcp-166.md
confidence: high
created: 2026-10-26
updated: 2026-10-26
qmd: "proprieta modulo BuildSitemapAction sitemap semantica SEO CMS"
sources:
  - "../../Fixcity/docs/wiki/concepts/sitemap-design-dcp-166.md"
  - ../sitemap.md
discussions: []
issues: []
---

# Proprietà del modulo

**Decisione.** `BuildSitemapAction` appartiene a `Modules/Seo`, non a `Modules/Fixcity`.

## Perché

1. **Dominio.** Genera il sitemap di pagine pubbliche; è una questione SEO, non Fixcity.
2. **Dipendenze.** Usa `Cms\Models\Page` (CMS) e `LaravelLocalization` (internazionalizzazione) — anche queste cross-module, ma la funzione è SEO.
3. **Entry point.** La rotta a livello radice è in `laravel/routes/web.php:25` con `BuildSitemapAction::class` diretto — non è un'azione Fixcity.

## Decisione

- Spostare `Modules/Fixcity/app/Actions/BuildSitemapAction.php` → `Modules/Seo/app/Actions/Sitemap/BuildSitemapAction.php`.
- Namespace: `Modules\Fixcity\Actions` → `Modules\Seo\Actions\Sitemap`.
- Riferimenti nella doc Fixcity (commento, DCP-166) si correggeranno qui.
- La rotta radice rimane invariata.

## Variabile chiave per evitare errori ricorrenti

Quando un'azione legge un modello cross-modulo (`Page`, `XotBase*`...) è sempre necessario capire, con `rg -n "use .*"`, chi importa e da dove. Se la classe dipende solo per un `use` meccanico ma il dominio è chiaramente SEO, si sposta nel modulo delle azioni associate al dominio.

## Stato (2026-10-26)

Lo spostamento e' fatto: la classe e' `Modules\Seo\Actions\Sitemap\BuildSitemapAction` (la sottocartella `Sitemap` e' il contesto, come da
`docs/wiki/rules/actions-domain-subfolders.md`) e la rotta `/sitemap.xml` in `laravel/routes/web.php` la richiama.

## Fonti degli URL di dettaglio: contratto e tag (DCP-273)

La sitemap non conosce i modelli degli altri moduli. Le pagine del CMS le legge da `Cms\Models\Page`; gli URL di dettaglio (articoli, eventi,
segnalazioni) li dichiara chi li possiede:

```php
// Modules/<Proprietario>/app/Actions/<Dominio>/Elenca...PathsAction.php
final class ListPublicTicketPathsAction implements SitemapPathsContract
{
    use QueueableAction;

    /** @return list<string> percorsi senza lingua ne' barra iniziale, gia' codificati: 'tickets/35' */
    public function execute(): array { /* stessa query della pagina di dettaglio */ }
}

// Modules/<Proprietario>/app/Providers/<Proprietario>ServiceProvider.php, register()
$this->app->tag([ListPublicTicketPathsAction::class], SitemapPathsContract::TAG);
```

`BuildSitemapAction` legge `app()->tagged(SitemapPathsContract::TAG)`, aggiunge ogni lingua, ordina e toglie i doppioni. La dipendenza va
dal proprietario verso Seo (`Blog -> Seo`, `Fixcity -> Seo`), mai il contrario: il grafo dei moduli resta senza cicli.

**Perche' non la config.** La config di modulo si carica come `Config::set('seo.config', ...)` senza override per tenant: una lista di classi
sarebbe un secondo posto da tenere allineato con il modulo che possiede la fonte.

**Lista di controllo per una nuova fonte** (cosa mi sarebbe servito in DCP-273):

1. Chi serve l'URL? Risolvere la rotta reale (`route:list`, o una richiesta HTTP). Il dettaglio di blog, eventi e segnalazioni lo serve la
   sola pagina Folio del tema `[container0]/[slug0]/index.blade.php`, non le pagine dei moduli (oscurate).
2. La fonte usa la **stessa query** della pagina di dettaglio (non una copia): un URL e' in sitemap se e solo se la sua pagina risponde con
   quel contenuto. Per gli articoli la query e' condivisa in `Blog\View\Composers\Queries\ThemeArticleQueries`.
3. L'insieme e' quello visibile a un **anonimo**, anche se la sitemap la genera un utente loggato (`includeOwnTickets: false`).
4. Prima di escludere una famiglia di URL come «dati personali» si legge la story che l'ha resa pubblica (per `/tickets/{id}` e' DCP-148).
5. Un test parte dalle **liste** del sito, raccoglie i link di dettaglio e controlla che stiano in sitemap (copertura), oltre al test che ogni
   URL in sitemap risponde 200 con il contenuto (precisione). Sta in `Modules/Fixcity/tests/Feature/Pages/SeoLinksTest.php`.

Vedi la story [DCP-273](../stories/dcp-273-sitemap-con-le-pagine-di-dettaglio-di-blog-ed-eventi.story.md).

## bmad/brainstorming/sitemap-folio-routing-completeness.md

<!-- source: bmad/brainstorming/sitemap-folio-routing-completeness.md -->

---
title: "BMAD Brainstorming — Sitemap + Folio generico: copertura totale"
type: brainstorming
status: active
tags: [seo, sitemap, folio, brainstorming, dcp-166, dcp-273]
created: 2026-10-26
updated: 2026-10-26
qmd: "brainstorming seo"
---

# Brainstorming

## Contesto
La sitemap aveva pagine di dettaglio mancanti? In realtà l'architettura era già completa: `SitemapPathsContract` + tag + `BuildSitemapAction`. Il dubbio era: **dove vive la blade dei ticket e perché**. Brainstorming:
- Blade nel tema? O in modulo? → Tema: è generica per tutti i container
- Query duplicata nella sitemap? → No, si riusa `BuildPublicTicketsQueryAction`
- Perché `tickets/{id}` non appare? → Dati (status/location) o runtime (module loader)

## Opzioni esplorate
1. **Blade in modulo** → scartata: ogni modulo avrebbe duplicato la shell Volt
2. **Blade in tema (generico)** → scelta: `[container0]/[slug0]` unico
3. **Sitemap leggera senza tag** → scartata: DCP-273 ha scelto il pattern con tag esplicito
4. **Sitemap con `lastmod`** → scartata: DCP-167 (niente data affidabile)

## Decisioni
- La sitemap e' **data-driven** dal CMS + tag dei moduli proprietari
- Il tema e' **proprietario** della pagina shell Folio
- Il contratto è **Seo → (Cms | proprietari)**

Vedi: `architecture-sitemap-completeness.md`, `architecture-sitemap-ownership.md`.

## bmad/completion.md

<!-- source: bmad/completion.md -->

---
title: "BMAD completion pack — Seo"
type: note
status: draft
updated: 2026-10-26
tags: [docs, seo, bmad]
qmd: "bmad completion pack   seo seo"
---
# BMAD completion pack — Seo

This is the owner-local BMAD entry point. Cross-owner contracts are in plans/fixcity-completion-architecture.md; the backlog is in docs/completion-backlog.md.

## Architecture

Boundary: metadata, canonical URLs and structured data.
- Inputs, outputs, authorization, persistence owner, failure behavior and localization must be recorded before implementation.
- Reuse XotBase, Queueable Actions, Folio/Volt, Filament schemas and shared theme components where applicable.
- No new Controller, Service, Bootstrap component, duplicate migration or mixed shortcut without an explicit decision.
- Shared files are serialized; owned files are declared in the story before parallel work.

## Brainstorming

- 5 Whys: identify why the current behavior exists before changing it.
- SCAMPER: reuse, simplify and remove duplicated paths before adding abstractions.
- Reverse brainstorm: list privacy, accessibility, migration, localization and provider failure modes.
- Top question: what user or operator promise does this owner protect?

## Stories

- Primary story map: plans/fixcity-completion-epics.md.
- Owner backlog: ../completion-backlog.md.
- New stories must use plans/stories, include Acceptance Criteria, Testing and Owned File/Module Scope.
- Mark work verified only with live evidence; historical status documents are context, not proof.

## Definition of done

- Intended behavior and caller map are documented.
- Focused test/static/UI evidence is recorded, with blockers explicit.
- Localization, security/privacy and accessibility impact are checked.
- Second Brain/Hindsight receives durable corrections and Graphify is updated after code changes.

## bmad/decision-log.md

<!-- source: bmad/decision-log.md -->

---
title: "Decision log — Seo"
type: decision-log
module: Seo
status: active
created: 2026-10-16
updated: 2026-10-20
tags: [bmad, decision-log, seo, no-services]
qmd: "decision log seo"
related:
  - ../bmad-planning.md
  - ../bmad-brainstorming.md
  - ./project-context.md
---

# Decision log — Seo

## 2026-10-20 — MetatagService: già Action (adapter), niente `app/Services/`

- **Stato:** `Modules/Seo/app/Services/` **assente**. L'API storica del monolite vive in `MetatagFacadeAdapter` (delega a QueueableActions). Non reintrodurre `MetatagService`.
- **Zombie:** `tests/Unit/Services/MetatagServiceExtendedTest.php.old` puntava a `Modules\Seo\Services\MetatagService` (classe inesistente) → rimosso in boy scout post-PHPStan-zero.
- **Track:** [services-to-actions-seo.story.md](../stories/services-to-actions-seo.story.md), census Xot [decision-log](../../../Xot/docs/wiki/reference/raccolta-storie-e-requisiti.md#decision-log-844831935a).

## 2026-10-16 — Kit BMAD owner

- **Decisione:** adottare `docs/bmad-planning.md` + `docs/bmad-brainstorming.md` + `docs/bmad/filament-blueprint.md` come SSoT di planning per questo owner.
- **Perche:** rimuovere stub copiati "Ticket Timeline" non pertinenti; allineare second brain e Filament blueprint allo scopo reale.
- **Track:** `quick-flow`

## bmad/filament-blueprint.md

<!-- source: bmad/filament-blueprint.md -->

---
title: "Filament Blueprint — Seo"
type: filament-blueprint
status: active
module: Seo
created: 2026-10-16
updated: 2026-10-16
tags: [bmad, filament, blueprint, seo]
qmd: "filament blueprint seo xotbase resource widget"
related:
  - ../bmad-planning.md
  - ../bmad-brainstorming.md
---

# Scopo

Contratto Filament del modulo **Seo**: chrome BO e/o widget FO senza violare
i confini di dominio.

## Regole non negoziabili

1. Estendere solo `XotBaseResource` / `XotBaseWidget` / basi Xot — mai classi Filament dirette.
2. Nessun `->label()` hardcoded: chiavi in `lang/<locale>/` del modulo.
3. Business logic nelle Actions del modulo, non nei form hooks grassi.
4. FO: widget montati esplicitamente; non abusare `discoverWidgets` per chrome.

## Resource / widget

- Nessuna Resource tipizzata in questo slice — documentare quando nasce.

## Form / Table / Infolist

Preferire triad schema dedicati (`*Form`, `*Table`, `*Infolist`) quando la Resource
cresce oltre pochi campi. Enum tipizzati al posto di option array.

## Policy e tenant

Ogni query Filament rispetta tenant + policy del modello owner. Nessun elenco
cross-tenant per comodita admin.

## Related

- Planning: [bmad-planning.md](../bmad-planning.md)
- Brainstorming: [bmad-brainstorming.md](../bmad-brainstorming.md)

## bmad/planning/sitemap-completeness-plan.md

<!-- source: bmad/planning/sitemap-completeness-plan.md -->

---
title: "BMAD Planning — Sitemap completeness (DCP-166 + DCP-273)"
type: planning
status: active
tags: [seo, sitemap, planning, dcp-166, dcp-273]
created: 2026-10-26
updated: 2026-10-26
qmd: "planning seo"
---

# Planning

## Obiettivo
Assicurare che `sitemap.xml` contenga tutte le pagine pubbliche: CMS, blog (`/it/blog/{slug}`), eventi (`/it/events/{slug}`), ticket (`/it/tickets/{id}`). Se un URL manca, la causa deve essere verificabile (data o runtime), non un bug dell'architettura.

## Fasi

1. **Verifica dati** (nessun codice da cambiare, solo ispezione)
   - `php artisan tinker`: `Ticket::find(35)->location`, `status->value`
   - `ThemeArticleQueries::publishedPostSlugs()` → verifica output
2. **Verifica tag** (codice già corretto, ma da documentare)
   - `BlogServiceProvider::register()` e `FixcityServiceProvider::register()` → tag OK
3. **Documentazione** (fatto: docs sopra)
4. **Test** (esistente: `SeoLinksTest.php` — verificare che passa con dati pubblici)

## bmad/plans/completion-plan.md

<!-- source: bmad/plans/completion-plan.md -->

# Piano di completamento — Seo

## Scopo
Rendere i contenuti pubblici trovabili e semanticamente corretti tramite metadati, canonical, sitemap e dati strutturati.

## Piano BMAD

1. Mappare generazione metatag, canonical, sitemap, schema e integrazione Cms/tema.
2. Definire precedenze tra default, contenuto localizzato e override tenant.
3. Verificare componenti Filament e rendering senza output HTML duplicato o invalido.
4. Completare `SettingPage` e `SeoConfigData` con valori non sensibili e realmente supportati.
5. Chiudere PHPStan, test di rendering, PHPMD, Insights e documentazione SEO.

## Criteri di accettazione
Ogni pagina ha metadati coerenti, canonical deterministico e output validabile senza rompere localizzazione o tema.

## bmad/project-context.md

<!-- source: bmad/project-context.md -->

---
title: "Project context — Seo"
type: constitution
module: Seo
track: quick-flow
status: active
created: 2026-10-16
updated: 2026-10-16
tags: [bmad, constitution, seo]
qmd: "project context seo costituzione"
related:
  - ../bmad-planning.md
  - ../bmad-brainstorming.md
  - ./filament-blueprint.md
---

# Costituzione — Seo

Rendere scopribili i contenuti pubblici comunali senza esporre ticket privati.

## Utenti

SEO editor, crawler, guest

## Vincoli

1. Docs solo in questo owner (`docs/`), mai `bmad-output/`.
2. Actions + XotBase Filament; mai Controllers.
3. Non assorbire scope degli owner collegati (vedi Out nel planning).

## Artefatti

- [bmad-planning.md](../bmad-planning.md)
- [bmad-brainstorming.md](../bmad-brainstorming.md)
- [filament-blueprint.md](./filament-blueprint.md)

## bmad/README.md

<!-- source: bmad/README.md -->

---
title: "README"
type: note
tags: [documentation]
created: 2026-10-06
updated: 2026-10-06
qmd: "README"
issues: []
discussions: []
status: active
---

# Seo bmad docs

## Kit BMAD owner (canonico)

- [BMAD Planning](../bmad-planning.md)
- [BMAD Brainstorming](../bmad-brainstorming.md)
- [Filament blueprint](./filament-blueprint.md)
- [Project context](./project-context.md)
- [Decision log](./decision-log.md)

This folder contains BMAD method documentation for the Seo module.

- [Schema articoli ed eventi](../stories/inbound-article-event-schema.story.md)
- [Dossier coordinatore](../../../Fixcity/docs/bmad/inbound-marketing/README.md)

## bmad/stories/seo.001-foundation.story.md

<!-- source: bmad/stories/seo.001-foundation.story.md -->

---
title: "Seo — Fondazione BMAD + metatag completo"
id: "seo.001-foundation"
module: Seo
type: story
status: todo
priority: high
created: 2026-11-04
---

# Seo.001 — Fondazione BMAD

## Contesto

Il modulo Seo ha test presenti (MetatagFacadeAdapterTest, CanonicalPathRedirectTest,
SitemapDetailTemplatesTest, SocialShareWidgetTest, ecc.) ma zero stories BMAD.
L'architettura è parzialmente definita in `docs/bmad/`.

## Obiettivo

Creare le stories fondamentali per portare Seo a completamento.

## Acceptance criteria

- [ ] `docs/bmad/prd.md` creato (se non presente)
- [ ] PHPStan zero errori su `Modules/Seo`
- [ ] `MetatagData` e `MetatagFacadeAdapter` documentati in wiki
- [ ] Coverage Pest ≥ 70%
- [ ] Tutti i test esistenti passano green

## Note tecniche

- Seguire architettura `docs/bmad/architecture-sitemap-ownership.md` esistente
- Non duplicare scope Cms

## bmad/stories/seo.002-sitemap-canonical.story.md

<!-- source: bmad/stories/seo.002-sitemap-canonical.story.md -->

---
title: "Seo — Sitemap + canonical redirect + robots.txt per tenant"
id: "seo.002-sitemap-canonical"
module: Seo
type: story
status: todo
priority: high
created: 2026-11-04
---

# Seo.002 — Sitemap, canonical, robots.txt

## Contesto

I test di sitemap e canonical esistono ma alcune funzionalità non sono
complete. robots.txt non è gestito per tenant.

## Obiettivo

Completare sitemap automatica da CMS, canonical redirect e robots.txt per tenant.

## Acceptance criteria

- [ ] Sitemap generata automaticamente da pagine CMS (integrazione con modulo Cms)
- [ ] `RedirectToCanonicalPath` middleware completo e testato
- [ ] `RedirectToPageAlias` middleware completo e testato
- [ ] robots.txt dinamico per tenant (via config Tenant)
- [ ] PHPStan zero errori su tutti i file coinvolti
- [ ] Test verde per: `CanonicalPathRedirectTest`, `SitemapDetailTemplatesTest`

## Note tecniche

- Sitemap usa `spatie/laravel-sitemap`
- Canonical dipende da configurazione metatag per pagina
- robots.txt letto da `config/<SERVER_NAME>/seo.php` (pattern Tenant)

## bmad/stories/seo.003-filament-panel.story.md

<!-- source: bmad/stories/seo.003-filament-panel.story.md -->

---
title: "Seo — Filament panel: gestione metatag e sitemap"
id: "seo.003-filament-panel"
module: Seo
type: story
status: todo
priority: medium
created: 2026-11-04
---

# Seo.003 — Filament Panel Seo

## Contesto

Non esiste interfaccia admin Filament per gestire metatag e configurazione SEO.

## Filament Blueprint

```
AdminPanelProvider (app/Providers/Filament/AdminPanelProvider.php)
│
├── Resources
│   └── MetatagResource      → CRUD metatag per route/slug
│
├── Pages
│   ├── SitemapSettingsPage  → configurazione inclusione/esclusione URL
│   └── RobotsSettingsPage   → gestione robots.txt per tenant
│
└── Widgets
    └── SocialShareWidget    → widget social share (già in test)
```

## Acceptance criteria

- [ ] `AdminPanelProvider` creato con `$name = 'Seo'`
- [ ] `MetatagResource` con lista, create, edit, delete
- [ ] `SitemapSettingsPage` con form abilitazione/disabilitazione URL
- [ ] Tutte le classi Filament estendono XotBase*
- [ ] PHPStan zero errori sul pannello
- [ ] Test Pest per almeno 2 pagine Filament

## Note tecniche

- Metatag usa `MetatagData` (spatie/laravel-data) già presente
- SocialShareWidget già testato in `tests/Unit/Filament/Widgets/`

## bmad/stories/setting-page-campi-reali.story.md

<!-- source: bmad/stories/setting-page-campi-reali.story.md -->

---
title: "SettingPage di Seo: gli alias delle pagine doppie"
status: done
module: Seo
type: story
qmd: "Seo SettingPage path_aliases SeoConfigData alias pagine doppie redirect 301 sitemap"
related:
  - ../../../../Xot/docs/bmad/stories/setting-page-campi-reali.story.md
---

# SettingPage di Seo: gli alias delle pagine doppie

## Fase BMAD

Build, dentro la story madre di Xot [setting-page-campi-reali](../../../../Xot/docs/wiki/reference/raccolta-storie-e-requisiti.md#setting-page-campi-reali-story-47a083e70a).
Richiesta dell'utente (testuale): "nei SettingPage il metodo getFormSchema non puo restituire [] in ogni modulo c'e'
qualcosa da settare".

## Cosa si configura davvero

| Campo | Default | Chi lo legge | Decisione |
|-------|---------|--------------|-----------|
| `path_aliases` | le 5 righe che stavano in `config/config.php` (`about`, `contatti`, `cookie`, `faqs`, `home`) | `RedirectToCanonicalPath::aliases()` (middleware globale, 301) e `BuildSitemapAction::indexableEntries()` (l'alias non entra in sitemap), tramite `SeoConfigData::make()->pathAliases()` | Repeater di righe `alias` / `target` |

I lettori leggevano `config('seo.config.path_aliases')`: il config del modulo viene registrato con `Config::set` e sostituisce il
ramo, quindi un valore del tenant non sarebbe mai arrivato. Ora leggono la Data, che legge `config/{tenant}/seo.php` con
`GetTenantConfigArrayAction` (niente `config:cache`). Il default vive solo nella Data; `config/config.php` ha un commento che la indica.

## Scelte

- **Lista di righe, non mappa.** `SaveTenantConfigAction` fonde le mappe per chiave: un alias tolto dal form tornerebbe nel file al
  salvataggio dopo. Una lista (come dice il commento di quella Action) sostituisce lo stato intero. La Data converte in mappa con
  `pathAliases()`.
- **Un giro di redirect e' un blocco del sito, quindi la Data lo impedisce due volte.** `pathAliases()` scarta alias vuoti, alias di se
  stessi, canonici che sono a loro volta alias e alias ripetuti; il form rifiuta il salvataggio se almeno una riga verrebbe scartata
  (`hasRejectedAliases()`, messaggio `errors.path_aliases`). L'alias riguarda solo percorsi con prefisso di lingua, quindi i pannelli
  `/{modulo}/admin` non sono raggiungibili da questa impostazione.
- **Un file sbagliato non rompe le richieste.** Il redirect e' un middleware globale: `prepareForPipeline()` riporta al default un valore che
  non e' una lista, scarta le righe che non sono testo/testo, toglie le chiavi uuid delle righe del form e legge `target` null (campo
  vuoto del form) come home.

## Lasciato fuori

- `site_title`, `site_description` (bozza di Codex): nessun lettore in `Seo`. Titolo e descrizione del sito sono nel file `metatag`
  (`MetatagData` di Xot, impostazione del modulo Tenant); `Seo\Datas\MetatagData` e' uno stato in memoria riempito dalla facade
  `Metatag`, non legge la configurazione.
- `indexable` (bozza di Codex): nessun lettore. Un interruttore "non indicizzare il sito" richiede di toccare Cms, che decide il
  `<meta name="robots">` (`ResolveRobotsPolicyAction`) e non dipende da Seo; `robots.txt` con `Disallow: /` da solo non toglie le
  pagine dall'indice (lo dice il commento di `BuildRobotsTxtAction`) e contraddice il `noindex`. Non aggiunto: servirebbe un punto di
  estensione in Cms. Mostrarlo ora sarebbe una bugia nel menu.
- `BuildRobotsTxtAction::PRIVATE_SEGMENTS`: costante legata da un test a `ResolveRobotsPolicyAction::HIDDEN_SEGMENTS`, non una
  preferenza.

## Verifica

- Pest `Modules/Seo/tests/Unit/Datas/SeoConfigDataTest.php`: 20 test (default uguali a oggi, valore del file del tenant, il middleware lo usa,
  elenco vuoto = nessun alias, giri/catene/ripetuti scartati e segnalati, file malformato, righe del form, campi = proprieta', etichette
  it/en, alias tolti dal config). Test del middleware e di `ResolvePathAliasAction` aggiornati per leggere la Data.
- Falliscono gia' prima di questa modifica, per motivi che non c'entrano: `ResolvePathAliasActionTest > keeps the JSON of every alias`
  (cerca i contenuti del modulo `TechPlanner`, assente in questo repo), i dataset `german` (`/de/`) di `RedirectToPageAliasTest` e
  `RedirectToCanonicalPathTest` (la lingua `de` non e' attiva nel tenant locale) e due test di `CanonicalPathRedirectTest` (404 su
  `/it/tickets`, pagine che il tenant locale non ha).
- PHPStan livello max sui file toccati: 0 errori. Pint: passed.
- Non verificato: il rendering reale del Repeater nel pannello (nessun browser); il test controlla lo schema, le chiavi e le etichette.

## contracts/README.md

<!-- source: contracts/README.md -->

---
title: "Contratti del modulo Seo"
type: index
tags: [contracts, actions, seo, indexnow, sitemap, robots]
created: 2026-11-18
updated: 2026-12-08
---

# Contratti del modulo Seo

Cosa promettono le Action di Seo che parlano con i motori di ricerca: l'invio delle URL a IndexNow, il file pubblico della chiave che i motori scaricano per verificarlo, la sitemap (con `<lastmod>` e hreflang)
e il `robots.txt`. Le altre Action (metatag, URL, link social) costruiscono testo senza effetti collaterali e sono coperte dai loro test. Il JSON-LD (`Organization`, `sameAs`, meta di verifica) non e' in Seo:
sta in Xot (`MetatagData`) e Cms (`BuildHeadSchemaAction`) e va coperto li'.

Il sito non e' ancora indicizzato: nessun contratto qui promette che una pagina entri nell'indice. Dicono cosa viene inviato, cosa e' elencato e cosa e' escluso.

Leggili prima di chiamare o modificare l'invio a IndexNow, la rotta `/{chiave}.txt`, la sitemap o `robots.txt`. Le invarianti con group si
verificano con `cd laravel && vendor/bin/pest Modules/Seo/tests --group=<ID>`; `— (non dimostrato)` e' debito dichiarato.

Formato (sei sezioni, tabella invarianti con ID, `@contract` nel docblock):
ADR [0012 di Xot](../../../Xot/docs/adr/0012-behavioral-contract-governance.md) e [regola canonica](../../../Xot/docs/rules/action-behavioral-contract.md).

## Contratti

IndexNow:

- [SubmitIndexNowAction](submit-index-now-action.md) — invia a `api.indexnow.org` solo URL dell'host, una volta, a blocchi da 10.000; spenta senza chiave valida.
- [ServeIndexNowKeyAction](serve-index-now-key-action.md) — `/{chiave}.txt` risponde solo per la chiave configurata, 404 per tutto il resto.

Agenti AI:

- [SearchSiteForAgentsAction](search-site-for-agents-action.md) — `GET|QUERY /.well-known/search`: passaggi in Markdown con fonte e punteggio, solo URL della sitemap.

Sitemap e robots:

- [BuildSitemapAction](build-sitemap-action.md) — `/sitemap.xml`: pagine CMS e percorsi dei moduli in ogni lingua, `<lastmod>` solo con date vere, hreflang.
- [BuildRobotsTxtAction](build-robots-txt-action.md) — `robots.txt` dell'Action: aree riservate chiuse in ogni lingua, solo se gia' `noindex` nel `<head>`.

## Stato di copertura

Aggiornato il 2026-11-26. 4 contratti, 24 invarianti: **17 dimostrate** da un test con group, 1 provata da test di Fixcity senza group, 6 promesse dal codice ma non dimostrate.

| Contratto | Invarianti | Dimostrate |
|---|---|---|
| SubmitIndexNowAction | 7 | 6 (manca INV-7, servizio irraggiungibile) |
| ServeIndexNowKeyAction | 3 | 2 (manca `SEO-INDEXNOW-KEY-INV-3`, `hash_equals`) |
| BuildSitemapAction | 9 | 4 (INV-6 provata in Fixcity senza group; INV-5, 7, 8, 9 no) |
| BuildRobotsTxtAction | 5 | 5 |

Il sito non e' indicizzato: «dimostrata» vuol dire che un test prova cosa l'Action produce, non che un motore la usi. Il file `robots.txt` servito in produzione e' quello statico di `public_html`, non l'output di `BuildRobotsTxtAction`:
vedi lo «Stato attuale» dell'[ADR 0001](../adr/0001-robots-disallow-subset-of-head-noindex.md).

## Backlog contract

Action del modulo senza contratto (nessuna scrive o chiama servizi esterni: lo script di audit ne conta 0):

| Action | Perche' |
|---|---|
| `Actions/Url/ResolvePathAliasAction.php`, `Actions/Url/NormalizeLocalizedPathAction.php` | Decidono i redirect 301 degli alias e quindi quale URL e' canonica (e quale entra in sitemap); hanno test unitari, nessun contratto. Candidate se gli alias si usano davvero. |
| `Actions/Metatag/*`, `Actions/GenerateSocialShareLinksAction.php` | Costruiscono testo/link senza effetti collaterali; i test unitari bastano. |
| JSON-LD (`Organization`, `sameAs`) | Non e' in Seo (Xot `MetatagData`, Cms `BuildHeadSchemaAction`): il contratto va scritto nel modulo proprietario. |

## Backlog test

| ID | Cosa servirebbe |
|---|---|
| SEO-INDEXNOW-INV-7 | `Http::fake(fn () => throw new ConnectionException('timeout'))`: `statuses === [0]`, nessuna eccezione, `Log::warning` scritto. |
| SEO-INDEXNOW-KEY-INV-3 | Un test sul sorgente (`hash_equals` presente in `ServeIndexNowKeyAction`); un test di tempo sarebbe instabile. Un test HTTP della rotta `/{chiave}.txt` completerebbe KEY-INV-1/2. |
| SEO-SITEMAP-INV-5 | Una fonte taggata senza `SitemapLastModifiedContract`: il suo `<url>` non ha `<lastmod>`. |
| SEO-SITEMAP-INV-6 | Aggiungere il group ai test di `Modules/Fixcity/tests/Feature/Pages/SeoLinksTest.php` (altro pacchetto); in Seo un test con pagina `auth.*`, alias e pagina `noindex`. |
| SEO-SITEMAP-INV-7, SEO-SITEMAP-INV-8, SEO-SITEMAP-INV-9 | Hreflang e `x-default` letti dal XML con una pagina scritta in due lingue; un percorso con `&`; ordine e `??=`. |

<!-- harness:owner-map:v1 -->

## Harness: ownership, evidenza e recupero (2026-11-27)

Owner: **Modules/Seo** (repository Git `module_seo_fila5`, potenzialmente indipendente). I contratti restano accanto alle Action, interfacce o superfici di questo package: root e Xot definiscono lo standard, non copiano le promesse. Per Action che persistono, chiamano servizi o producono side effect servono le sei sezioni Input, Output, Invarianti, Effetti collaterali, Errori, Non fa, e il docblock della classe rimanda al file con `@see` e `@contract`. Ogni ID di invariante è stabile e punta a un `->group('<ID>')` Pest effettivo, oppure è segnato `non dimostrata`; senza classe PHP non si inventano Action o contratti. Ogni promessa nuova richiede riscontro nel codice owner e prova Pest o browser.

Riferimenti: [decisione harness del progetto](https://github.com/festionali/base_restaurant_fila5/blob/dev/docs/adr/harness-adoption.md) · [esecuzione dell'harness](https://github.com/festionali/base_restaurant_fila5/blob/dev/.harness/README.md) · [Xot ADR 0018, harness](https://github.com/festionali/base_restaurant_fila5/blob/dev/laravel/Modules/Xot/docs/adr/0018-agent-harness.md) · [Xot ADR 0012, governance dei contratti](https://github.com/festionali/base_restaurant_fila5/blob/dev/laravel/Modules/Xot/docs/adr/0012-behavioral-contract-governance.md) · [standard di authoring Xot](https://github.com/laraxot/module_xot_fila5/blob/dev/docs/contracts/contract-authoring-standard.md) · [issue #95](https://github.com/festionali/base_restaurant_fila5/issues/95) · [ADR del package](../adr/README.md).

- **BMAD**: la Story dell'owner è il Task Contract; prima di cambiare una decisione o una promessa fissa `scope`, `must_not_change`, `evidence`, `approval_required` nei task rischiosi.
- **Verifica**: `php .harness/bin/verify` dalla root controlla solo la struttura; la prova funzionale (Pest dell'owner, browser E2E) è separata. Senza group Pest o con suite non eseguita lo stato è **NON DIMOSTRATO**, mai PASS presunto.
- **ECC**: un indice con marker di merge è invalido; citare una suite non significa averla eseguita (`pass`, `fail`, `non eseguito`).
- **Second Brain**: QMD/Graphify e `.harness/memory/{facts,lessons}.md` sono puntatori a evidenza datata, non copie dei contratti.

## contracts/serve-index-now-key-action.md

<!-- source: contracts/serve-index-now-key-action.md -->

---
title: "Contratto — ServeIndexNowKeyAction"
type: contract
action: "Modules\\Seo\\Actions\\IndexNow\\ServeIndexNowKeyAction"
module: Seo
status: active
tags: [contract, action, indexnow, route]
created: 2026-11-24
updated: 2026-11-26
related:
  - ../adr/0002-search-engine-presence.md
  - ../../app/Actions/IndexNow/ServeIndexNowKeyAction.php
  - ../../routes/web.php
  - ../../tests/Feature/IndexNow/IndexNowTest.php
---

# ServeIndexNowKeyAction

Il file di verifica IndexNow: `GET /{chiave}.txt` risponde con la chiave, solo se è quella configurata. Rotta
`seo.indexnow.key` in `routes/web.php`, alla radice del sito (senza lingua), registrata **dopo** `/robots.txt`.
Sorgente: `app/Actions/IndexNow/ServeIndexNowKeyAction.php`.

Test: `cd laravel && vendor/bin/pest Modules/Seo/tests/Feature/IndexNow/IndexNowTest.php --group=SEO-INDEXNOW-KEY-INV-1`.

## Input

- `string $key`: la parte del percorso prima di `.txt` (la rotta ammette solo `[A-Za-z0-9-]{8,128}`).
- La chiave del tenant da `SeoConfigData::make()->indexNowKey()`.

## Output

- `Response` 200, `Content-Type: text/plain; charset=UTF-8`, corpo = la chiave configurata.
- Altrimenti `NotFoundHttpException` (404), come se la rotta non esistesse.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| SEO-INDEXNOW-KEY-INV-1 | Risponde 200 solo per la chiave configurata; qualunque altra `/{x}.txt` è 404. | `SEO-INDEXNOW-KEY-INV-1` |
| SEO-INDEXNOW-KEY-INV-2 | Con IndexNow spento o chiave malformata (corta, caratteri non ammessi) non esiste nessun file: sempre 404. | `SEO-INDEXNOW-KEY-INV-2` |
| SEO-INDEXNOW-KEY-INV-3 | Il confronto è a tempo costante (`hash_equals`, `ServeIndexNowKeyAction.php` riga 25): la rotta non aiuta a indovinare la chiave per tentativi. | — (non dimostrato) |

## Effetti collaterali

- Nessuno: legge la configurazione del tenant e risponde.

## Errori

- `abort(404)` per ogni chiave non configurata; nessun altro errore.

## Non fa

- Non serve altri file `.txt` (es. `robots.txt`, che ha la sua rotta registrata prima, o `llms.txt`, escluso dall'ADR).
- Non invia nulla ai motori: lo fa [SubmitIndexNowAction](submit-index-now-action.md).
- Non scrive un file su disco: la chiave vive nella configurazione del tenant e la risposta è dinamica.

## Limiti noti

- **`SEO-INDEXNOW-KEY-INV-3` non ha test.** Si verifica solo leggendo la riga 25; nessun test fuori da Seo la copre (`rg SEO-INDEXNOW Modules Themes tests` trova solo `IndexNowTest.php`). Nessuna regola automatica impedisce di sostituire `hash_equals` con `===`: proposta, un test che legge il sorgente e cerca `hash_equals` (un test di tempo sarebbe instabile).
- La chiave non e' un segreto per protocollo (e' pubblica in `/{chiave}.txt`): il confronto a tempo costante limita l'enumerazione, non protegge un dato riservato.
- Il test esercita l'Action chiamandola direttamente (`(new ServeIndexNowKeyAction)(...)`): la rotta `seo.indexnow.key` (vincolo `[A-Za-z0-9-]{8,128}`, registrata dopo `/robots.txt`) non ha un test HTTP.

## contracts/submit-index-now-action.md

<!-- source: contracts/submit-index-now-action.md -->

---
title: "Contratto — SubmitIndexNowAction"
type: contract
action: "Modules\\Seo\\Actions\\IndexNow\\SubmitIndexNowAction"
module: Seo
status: active
tags: [contract, action, indexnow, http]
created: 2026-11-19
updated: 2026-11-26
related:
  - ../adr/0002-search-engine-presence.md
  - ../../app/Actions/IndexNow/SubmitIndexNowAction.php
  - ../../app/Console/Commands/SubmitIndexNowCommand.php
  - ../../tests/Feature/IndexNow/IndexNowTest.php
---

# SubmitIndexNowAction

Avvisa i motori IndexNow (Bing, Yandex, Seznam, Naver…) che delle URL del sito sono nuove o cambiate. Perché:
[ADR presenza nei motori di ricerca](../adr/0002-search-engine-presence.md). Sorgente:
`app/Actions/IndexNow/SubmitIndexNowAction.php`; chiamante: il comando `seo:indexnow`
(`app/Console/Commands/SubmitIndexNowCommand.php`).

Test: `cd laravel && vendor/bin/pest Modules/Seo/tests/Feature/IndexNow/IndexNowTest.php` (oppure `--group=SEO-INDEXNOW-INV-<N>`).

## Input

| Fonte | Valore | Note |
|---|---|---|
| `$urls` | `list<string>` | URL assolute, di solito quelle nuove o cambiate della sitemap |
| `SeoConfigData::make()->indexNowKey()` | `?string` | chiave del tenant (`indexnow_key`), valida solo se `^[A-Za-z0-9-]{8,128}$`; altrimenti `null` = spento |
| `url('/')` | host del sito | le URL di un altro host si scartano |

## Output

`array{submitted: int, skipped: int, statuses: list<int>}`:

- `submitted`: URL dei blocchi accettati (200 o 202);
- `skipped`: URL scartate prima dell'invio (non valide, di un altro host, doppie), oppure tutte se IndexNow è spento;
- `statuses`: un codice HTTP per blocco inviato, `0` se il servizio non è raggiungibile.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| SEO-INDEXNOW-INV-1 | Senza chiave valida non parte nessuna richiesta: `submitted = 0`, `skipped = count($urls)`, `statuses = []`. | `SEO-INDEXNOW-INV-1` |
| SEO-INDEXNOW-INV-2 | Si inviano solo URL valide dell'host del sito, ciascuna una volta. | `SEO-INDEXNOW-INV-2` |
| SEO-INDEXNOW-INV-3 | Endpoint unico `https://api.indexnow.org/indexnow` (`DEFAULT_ENDPOINT`): i motori aderenti si condividono l'invio. | `SEO-INDEXNOW-INV-3` |
| SEO-INDEXNOW-INV-4 | Il corpo è `{host, key, keyLocation, urlList}` con `keyLocation = <schema delle URL>://<host>/<chiave>.txt`, mai l'host della richiesta corrente. | `SEO-INDEXNOW-INV-4` |
| SEO-INDEXNOW-INV-5 | Blocchi di al massimo 10.000 URL (`MAX_URLS_PER_REQUEST`), una richiesta per blocco. | `SEO-INDEXNOW-INV-5` |
| SEO-INDEXNOW-INV-6 | Un rifiuto (codice diverso da 200/202) non conta le URL del blocco in `submitted` e il codice compare in `statuses`. | `SEO-INDEXNOW-INV-6` |
| SEO-INDEXNOW-INV-7 | Servizio irraggiungibile = `0` in `statuses`, nessuna eccezione. | — (non dimostrato) |

## Effetti collaterali

- Una richiesta HTTP `POST` JSON per blocco a `api.indexnow.org`, timeout 15 secondi.
- `Log::warning` (`IndexNow unreachable` / `IndexNow refused the submission`) con il numero di URL, mai le URL.

## Errori

- Nessuna eccezione verso il chiamante per errori di rete o rifiuti del servizio (400, 403, 422, 429): sono codici in
  `statuses`. Il comando decide cosa ricordare come inviato.

## Non fa

- Non ricorda cosa ha inviato né quando: lo stato (`storage/app/seo/indexnow-submitted.json`, URL => data dell'ultimo
  invio) e la scelta delle URL «nuove o cambiate» per `<lastmod>` sono del comando `seo:indexnow`.
- Non legge la sitemap: le URL le passa il chiamante.
- Non serve il file della chiave: lo fa [ServeIndexNowKeyAction](serve-index-now-key-action.md).
- Non avvisa Google (non aderisce a IndexNow): per Google valgono sitemap e Search Console.
- Non ritenta né mette in coda dopo un 429: aggiungere un retry automatico va contro la richiesta del protocollo di
  inviare solo URL cambiate.
- Non garantisce l'indicizzazione: 200 vuol dire solo «ricevute».

## Limiti noti

- **INV-7 non ha test.** Il ramo e' `SubmitIndexNowAction.php` righe 86-89 (`catch (ConnectionException)`); `IndexNowTest` simula solo risposte HTTP (200, 202, 403) con `Http::fake()`, mai `Http::fake(fn () => throw new ConnectionException(...))`. Nessun altro test del repository tocca questa Action (`rg SEO-INDEXNOW Modules Themes tests`).
- **Solo `ConnectionException` e' intercettata**: ogni altra eccezione risale al chiamante; il comando `seo:indexnow` e' lanciato da `deploy.sh` (riga 229) con `|| echo`, quindi un fallimento non ferma il deploy.
- **Un invio riuscito non prova l'indicizzazione**: 200/202 vuol dire «ricevute». Il sito non e' ancora indicizzato; la misura e' in Bing Webmaster Tools e Search Console, non qui.
- La scelta di cosa inviare (URL nuove o con `<lastmod>` piu' recente) e lo stato su disco sono del comando e non hanno un invariante in questo contratto: il test «resends a sitemap url only when its lastmod is newer…» prova la lettura della sitemap (`SEO-SITEMAP-INV-4`), non il file di stato.

## index.md

<!-- source: index.md -->

---
title: "Seo module: indice documentazione"
type: index
status: active
canonical: true
updated: 2026-12-23
tags: [seo, docs, index, canonical]
qmd: "seo module docs index master catalogo canonico superseded duplicati stub stale pilot docs-organization"
related:
  - ./stories/0004-docs-organization-pilot.story.md
  - ./stories/0002-docs-index-audit.story.md
issues: []
discussions: []
---

# Indice del modulo Seo

La [presentazione](README.md) riassume le funzioni del modulo. Per modificare il comportamento pubblico, partire dai [contratti](contracts/README.md) e dalle [decisioni architetturali](adr/README.md).

## Comportamento pubblico

| Funzione | Riferimenti |
|---|---|
| Sitemap e lingue disponibili | [Copertura e fonti](wiki/concepts/sitemap-coverage-contract.md) · [Contratto](contracts/build-sitemap-action.md) |
| Indicizzazione | [Robots](contracts/build-robots-txt-action.md) · [Presenza sui motori](adr/0002-search-engine-presence.md) |
| IndexNow | [Chiave di verifica](contracts/serve-index-now-key-action.md) · [Invio URL](contracts/submit-index-now-action.md) |
| Ricerca per agenti | [Endpoint e metadati](adr/0004-search-for-agents-endpoint.md) · [Test di comportamento](contracts/search-site-for-agents-action.md) |
| Metadati | [Facade e stato](services-to-adapters-conversion.md) · [Componente Head](ecc/head-component.md) |
| Condivisione | [Social share](social-share.md) · [Promozione](promotion.md) |

## Sviluppo e manutenzione

- [Configurazione](configuration.md), [manuali](manuals/README.md) e [piano di sviluppo](roadmap.md).
- [Piano BMAD](bmad/README.md), [Filament Blueprint](bmad/filament-blueprint.md) e [storie](stories/).
- [Verifiche di architettura](../tests/Unit/Architecture/), [test funzionali](../tests/Feature/) e [test unitari](../tests/Unit/).
- [Registro della wiki](wiki/log.md), [ricerca QMD](qmd-setup.md) e [verifica della sitemap](wiki/concepts/sitemap-verification-summary.md).

## Materiale storico

Il [precedente indice](00-index.md) e il [documento storico sul modulo](philosophy-religion.md) citano anche strutture superate. La [storia di revisione](stories/0007-audit-qualita.story.md) documenta la migrazione della facade.

## README.md

<!-- source: README.md -->

---
title: "Modulo Seo"
type: documentation
status: active
tags: [seo, sitemap, robots, metatag, indexnow, documentation]
created: 2026-09-26
updated: 2026-11-19
qmd: "seo modulo presentazione sitemap robots metatag canonical alias indexnow social share"
issues: [64]
discussions: []
---

# Modulo Seo

Presentazione del modulo. L'indice completo della documentazione e' **[index.md](./index.md)** (unico indice di `docs/`).

## Cosa fa

| Funzione | Dove | Note |
|----------|------|------|
| `/sitemap.xml` | `app/Actions/Sitemap/BuildSitemapAction.php` | Pagine pubbliche in tutte le lingue, con `<lastmod>`; altri moduli aggiungono percorsi registrandosi sotto `SitemapPathsContract::TAG` |
| `/robots.txt` | `app/Actions/Robots/BuildRobotsTxtAction.php` | Chiude le aree private in ogni lingua e dichiara la sitemap con URL assoluto |
| `php artisan seo:robots` | `app/Console/Commands/WriteRobotsTxtCommand.php` | Scrive nella document root lo stesso `robots.txt` servito dalla rotta (`--dry-run` lo stampa soltanto) |
| Redirect canonico 301 | `app/Http/Middleware/RedirectToCanonicalPath.php` | Lingua minuscola, niente doppio slash o slash finale, alias di pagina (`SeoConfigData::pathAliases()`); solo GET/HEAD |
| Metatag della pagina | facade `Metatag` -> `app/Adapters/MetatagFacadeAdapter.php` | Stato per richiesta in `MetatagState`, letto e scritto dalle Action in `app/Actions/Metatag/` |
| Condivisione social | `app/Actions/GenerateSocialShareLinksAction.php`, `SocialShareWidget` | Dati in `app/Datas/SocialShareData.php` |
| Impostazioni | `app/Filament/Pages/SettingPage.php`, `app/Datas/SeoConfigData.php` | File `seo` del tenant |

Le lingue gestite sono quelle di `config('laravellocalization.supportedLocales')`.

Rende il sito trovabile: sitemap e `robots.txt` dinamici, redirect canonici, metatag della pagina, link di
condivisione social e notifica IndexNow. Senza modelli ne' migrazioni: lo stato vive per richiesta (metatag) o nel
file `seo` del tenant. La mappa completa della documentazione e' in **[00-index.md](./00-index.md)**.

Principio: *i metadati sono SEO gratis, si automatizzano*. L'autore di una pagina non deve conoscere SEO: titolo,
descrizione e tipo bastano, il resto lo producono le Action del modulo.

## Cosa fa

| Funzione | Dove | Note |
|----------|------|------|
| `/sitemap.xml` | `app/Actions/Sitemap/BuildSitemapAction.php` | Pagine pubbliche in tutte le lingue, con `<lastmod>`; altri moduli aggiungono percorsi registrandosi sotto `SitemapPathsContract::TAG` |
| `/robots.txt` | `app/Actions/Robots/BuildRobotsTxtAction.php` | Chiude le aree private in ogni lingua e dichiara la sitemap con URL assoluto |
| `php artisan seo:robots` | `app/Console/Commands/WriteRobotsTxtCommand.php` | Scrive nella document root lo stesso `robots.txt` servito dalla rotta (`--dry-run` lo stampa soltanto) |
| IndexNow | `app/Actions/IndexNow/`, `app/Console/Commands/SubmitIndexNowCommand.php` | File di verifica della chiave e invio delle URL nuove con `php artisan seo:indexnow`; spento se manca la chiave |
| Redirect canonico 301 | `app/Http/Middleware/RedirectToCanonicalPath.php` | Lingua minuscola, niente doppio slash o slash finale, alias di pagina (`SeoConfigData::pathAliases()`); solo GET/HEAD |
| Metatag della pagina | facade `Metatag` -> `app/Adapters/MetatagFacadeAdapter.php` | Stato per richiesta in `MetatagState`, letto e scritto dalle Action in `app/Actions/Metatag/` |
| Condivisione social | `app/Actions/GenerateSocialShareLinksAction.php`, `SocialShareWidget` | Dati in `app/Datas/SocialShareData.php` |
| Impostazioni | `app/Filament/Pages/SettingPage.php`, `app/Datas/SeoConfigData.php` | File `seo` del tenant: alias di pagina e chiave IndexNow |

Le lingue gestite sono quelle di `config('laravellocalization.supportedLocales')`.

## Dove leggere

- Struttura e regole di costruzione: [architecture.md](./architecture.md)
- Metatag e contratto dei dati: [metatag.md](./metatag.md)
- Condivisione social: [social-share.md](./social-share.md)
- Impostazioni, rotte, comandi: [configuration.md](./configuration.md)
- Decisioni e contratti verificabili: [adr/README.md](./adr/README.md), [contracts/README.md](./contracts/README.md)
- Cosa c'e' e cosa manca: [roadmap.md](./roadmap.md)

## Qualita'

```bash
cd laravel
./vendor/bin/phpstan analyse Modules/Seo --memory-limit=-1   # livello max, 0 errori
./vendor/bin/pest Modules/Seo/tests
```

Dettaglio dei gate e delle cause radice chiuse: [testing-and-quality.md](./testing-and-quality.md). Audit e lavoro in
corso: [stories/0007-audit-qualita.story.md](./stories/0007-audit-qualita.story.md).

## Raccolte tematiche

- [Conoscenza](wiki/reference/raccolta-conoscenza.md) · 5 fonti

## roadmap.md

<!-- source: roadmap.md -->

---
title: "Seo: stato e roadmap"
type: roadmap
status: active
module: Seo
tags: [seo, roadmap, schema-org, json-ld]
qmd: "seo roadmap stato implementato pianificato schema.org json-ld analytics fuori ambito obiettivi"
related:
  - ./architecture.md
  - ./configuration.md
---

# Stato e roadmap

Verificato sul codice del modulo. Solo cio' che e' elencato come "Fatto" esiste in `app/`.

## Obiettivi e fuori ambito

- Obiettivo: contenuti pubblici scopribili e indicizzati in modo coerente (metadati, segnali leggibili dalle macchine,
  canonicalizzazione), senza esporre le aree private.
- Fuori ambito: sostituire il CMS o il rendering dei temi; conoscere i modelli dei moduli consumatori (la sitemap si
  alimenta per contratto, vedi [architecture.md](./architecture.md)).

## Fatto

### Snapshot legacy: obiettivi 2025
- [ ] All planned features implemented
- [ ] Test coverage > 80%
- [ ] Performance optimized
- [ ] Documentation complete
- [ ] Production ready
- [ ] User satisfaction > 4.5/5

---

**Next Review**: 2025-11-01
**Status**: 🚧 PLANNING
**Confidence Level**: 70%

---

*Questa roadmap è specifica per il modulo Seo e viene aggiornata regolarmente in base ai progressi e alle nuove esigenze.*
---
### Roadmap documentale
# Roadmap (Module Seo)

## Current roadmap

- Overview
- Now
- Next
- Later
- Risks and dependencies

## Legacy / existing roadmap docs

- [phpstan-roadmap.md](phpstan-roadmap.md)
- [roadmap/00-index.md](roadmap/00-index.md)
- roadmap/00-overview.md
- [roadmap/01-current-state.md](roadmap/01-current-state.md)
- roadmap/01-now.md
- [roadmap/02-goals.md](roadmap/02-goals.md)
- roadmap/02-next.md
- roadmap/03-later.md
- [roadmap/03-workstreams.md](roadmap/03-workstreams.md)
- [roadmap/04-milestones.md](roadmap/04-milestones.md)
- roadmap/04-risks.md
- [roadmap/05-risks.md](roadmap/05-risks.md)
- [roadmap/legacy-roadmap.md](roadmap/legacy-roadmap.md)
- [roadmap/legacy/legacy-roadmap-x.md](roadmap/legacy/legacy-roadmap-x.md)
- [roadmap/phases.md](roadmap/phases.md)
- [roadmap/quality.md](roadmap/quality.md)
- [roadmap/vision.md](roadmap/vision.md)
- [seo-optimization-roadmap.md](seo-optimization-roadmap.md)
# Roadmap Modulo Seo

**Versione**: 2025.10
**Status**: 🚧 IN CORSO (80%)
**Priorità**: HIGH
**Allineamento**: Laravel 11.x/12-ready · Filament 4.x compatibile · PHPStan Level 9 (0 errori)

## 📊 Progress Overview
| Categoria | Progresso | Note |
|-----------|-----------|------|
| Core Features | 85% | Base solida |
| Performance | 80% | Ottimizzato |
| Documentation | 70% | Da aggiornare |
| Test Coverage | 75% | Buona copertura |
| Security | 85% | Standard elevati |
| Code Quality | 80% | Analisi PHPStan in corso |

## Stato Attuale
- **Versione**: 2025.10
- **Stato Implementazione**: 80%
- **Priorità**: HIGH
- **Dipendenze**: UI, User, Activity
- **Tech Stack**: Laravel 11.x, Filament 4.x, PHPStan Level 9

## Analisi PHPStan
- [Livello 1](phpstan/level_1.md) _(target mancante, verificato 2026-10-08)_ - Errori base e struttura
- [Livello 2](phpstan/level_2.md) _(target mancante, verificato 2026-10-08)_ - Tipi di base
- [Livello 3](phpstan/level_3.md) _(target mancante, verificato 2026-10-08)_ - Tipi più rigorosi
- [Livello 4](phpstan/level_4.md) _(target mancante, verificato 2026-10-08)_ - Tipi di array
- [Livello 5](phpstan/level_5.md) _(target mancante, verificato 2026-10-08)_ - Tipi di oggetti
- [Livello 6](phpstan/level_6.md) _(target mancante, verificato 2026-10-08)_ - Tipi di callback
- [Livello 7](phpstan/level_7.md) _(target mancante, verificato 2026-10-08)_ - Tipi generici
- [Livello 8](phpstan/level_8.md) _(target mancante, verificato 2026-10-08)_ - Tipi union
- [Livello 9](phpstan/level_9.md) _(target mancante, verificato 2026-10-08)_ - Tipi avanzati
- [Livello 10](phpstan/level_10.md) _(target mancante, verificato 2026-10-08)_ - Tipi massimi
- [Livello Max](phpstan/level_max.md) _(target mancante, verificato 2026-10-08)_ - Analisi completa

## Task & Progress

### Completato (100%)
- [x] SEO management base
- [x] Meta tags system
- [x] Sitemap generation
- [x] API endpoints
- [x] Basic analytics

### In Progress (50%)
- [ ] Performance optimization
- [ ] Advanced analytics
- [ ] Integration tests
- [ ] API documentation
- [ ] Content analysis
- [ ] Risoluzione errori PHPStan

### Da Fare (0%)
- [ ] AI content optimization
- [ ] Advanced reporting
- [ ] Real-time monitoring
- [ ] Competitor analysis
- [ ] Training system

## Analisi di Sistema

### Performance
- [Analisi Performance](roadmap/performance.md) _(target mancante, verificato 2026-10-08)_
  - Page analysis
  - Sitemap generation
  - Analytics processing
  - Cache strategy

### Design e UX
- [Design System](roadmap/design_ux.md) _(target mancante, verificato 2026-10-08)_
  - SEO Manager
  - Analytics Dashboard
  - Content Analyzer
  - Report Generator

### Sicurezza
- [Analisi Sicurezza](roadmap/sicurezza.md) _(target mancante, verificato 2026-10-08)_
  - Data Protection
  - Access Control
  - Analytics Security
  - System Security

## Metriche di Successo

### Performance
- Analysis Time < 1s
- Sitemap Gen < 5s
- Analytics Process < 2s
- Cache Hit Rate > 95%

### Qualità
- Test Coverage > 85%
- Zero Critical Bugs
- Documentation Complete
- Code Quality High
- PHPStan Level 10 Passed

### Business
- SEO Ranking +40%
- Traffic Growth +35%
- Conversion Rate +25%
- API Usage +50%

## Piano di Testing

### Unit Testing
- SEO Tests
- Analytics Tests
- Sitemap Tests
- Security Tests

### Integration Testing
- API Tests
- UI Tests
- Performance Tests
- Security Tests

### Security Testing
- Data Protection
- Access Control
- Analytics Security
- System Security

## Documentazione

### Tecnica
- [API Reference](roadmap/api_reference.md) _(target mancante, verificato 2026-10-08)_
- [Architecture](roadmap/architecture.md) _(target mancante, verificato 2026-10-08)_
- [Performance Guide](roadmap/performance_guide.md) _(target mancante, verificato 2026-10-08)_
- [Security Guide](roadmap/security_guide.md) _(target mancante, verificato 2026-10-08)_
- [PHPStan Analysis](phpstan/) _(target mancante, verificato 2026-10-08)_

### Utente
- [SEO Guide](roadmap/seo_guide.md) _(target mancante, verificato 2026-10-08)_
- [Admin Guide](roadmap/admin_guide.md) _(target mancante, verificato 2026-10-08)_
- [Best Practices](roadmap/best_practices.md) _(target mancante, verificato 2026-10-08)_
- [Troubleshooting](roadmap/troubleshooting.md) _(target mancante, verificato 2026-10-08)_

## Next Steps

### Immediati
1. [ ] Optimize Performance
2. [ ] Complete Analytics
3. [ ] Add Content Analysis
4. [ ] Risolvere errori PHPStan

### A Medio Termine
1. [ ] Implement AI Optimization
2. [ ] Improve API Docs
3. [ ] Enhance Security
4. [ ] Migliorare tipizzazione

### A Lungo Termine
1. [ ] Real-time Monitoring
2. [ ] Competitor Analysis
3. [ ] Training System
4. [ ] Raggiungere livello max PHPStan

## Analisi Statica del Codice (PHPStan)

L'analisi statica del codice è stata effettuata utilizzando PHPStan a diversi livelli di rigore.
I risultati completi sono disponibili nella cartella [docs/phpstan](phpstan/) _(target mancante, verificato 2026-10-08)_.

### Stato Attuale

| Livello | Stato | Errori | Azioni Richieste |
|---------|-------|--------|------------------|
| Livello 1 | ⚠️ Non analizzato | - | Eseguire analisi |
| Livello 2 | ⚠️ Non analizzato | - | Eseguire analisi |
| Livello 3 | ⚠️ Non analizzato | - | Eseguire analisi |
| Livello 4 | ⚠️ Non analizzato | - | Eseguire analisi |
| Livello 5 | ⚠️ Non analizzato | - | Eseguire analisi |
| Livello 6 | ⚠️ Non analizzato | - | Eseguire analisi |
| Livello 7 | ⚠️ Non analizzato | - | Eseguire analisi |
| Livello 8 | ⚠️ Non analizzato | - | Eseguire analisi |
| Livello 9 | ⚠️ Non analizzato | - | Eseguire analisi |
| Livello 10 | ⚠️ Non analizzato | - | Eseguire analisi |
| Livello max | ⚠️ Non analizzato | - | Eseguire analisi |

### Obiettivi di Qualità

Secondo le "Regole Windsurf per base_predict_fila5_mono", gli obiettivi per l'analisi PHPStan sono:

- Iniziare dal livello 1 per i nuovi moduli
- Assicurarsi che tutto il codice passi almeno il livello 5
- Mirare al livello 9 come obiettivo finale per tutto il codice
- Documentare i problemi non risolvibili con annotazioni @phpstan-ignore

### Piano d'Azione

1. Risolvere gli errori partendo dal livello più basso
2. Prioritizzare gli errori più critici e ripetitivi
3. Aggiornare la documentazione del codice con annotazioni PHPDoc complete
4. Implementare test unitari per verificare il comportamento corretto
5. Eseguire regolarmente l'analisi PHPStan durante lo sviluppo

---
### Capacità implementate
- `sitemap.xml` multi-lingua con hreflang e `<lastmod>`, alimentata dalle pagine CMS e dai moduli che si registrano col tag
  `SitemapPathsContract::TAG`.
- `robots.txt` dinamico con aree riservate chiuse in ogni lingua e `Sitemap:` assoluta; comando `seo:robots`.
- Redirect canonico 301 (lingua minuscola, niente doppio slash, alias di pagina configurabili per tenant).
- IndexNow: file di verifica della chiave e invio delle URL nuove (`seo:indexnow`).
- Metatag per richiesta (facade `Metatag`), componente `seo::components.head` con Open Graph, Twitter Card e JSON-LD
  `WebSite`.
- Condivisione social (Action, componente Blade, widget Filament).
- PHPStan livello max a 0 errori, suite Pest del modulo.

## Pianificato, non implementato

| Tema | Note |
|------|------|
| JSON-LD per le pagine di dettaglio (Event, EventSeries, Place, Organization, Person, Breadcrumb, FAQ) | Seo assembla il grafo e lo inietta nella pagina; i dati vengono dai moduli proprietari (eventi, luoghi) tramite un contratto/DTO, non da Seo. Vincoli di modellazione: con `eventSchedule` non emettere anche `startDate`/`endDate` sullo stesso `Event`; usare `attendee`, non `attendees` (superseded). Validare con il Rich Results Test di Google e con validator.schema.org. |
| Analytics e monitoraggio dello stato SEO delle pagine | integrazione con strumenti esterni; nessun codice oggi |
| Suggerimenti di ottimizzazione e punteggio SEO | idea futura (anche assistita da AI); nessun codice oggi |
| Core Web Vitals, report periodici, analisi dei concorrenti | idee future, nessun codice oggi |
| Policy e test sui formati dei metatag, caching dei metatag frequenti | lacune note dell'adapter |
| Sitemap index per volumi molto grandi | la sitemap attuale e' un unico file |

Le idee pianificate non sono impegni: prima di iniziarne una va scritta la story nel modulo (`docs/stories/`).

## stories/0002-docs-index-audit.story.md

<!-- source: stories/0002-docs-index-audit.story.md -->

---
title: "docs index audit.story"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "docs index audit.story"
issues: []
discussions: []
---

# Story: docs index audit — Seo

**Phase**: BMAD Build (docs-only maintenance).
**Scope**: Audit and rebuild `Modules/Seo/docs/index.md` as a topic-organized master index covering all 193 `.md` files under `docs/`. No file renamed, moved, or deleted.
**Result**: New `docs/index.md` links every file directly or via the "Storico / da consolidare" section, split into duplicate content, `module: theme` stub pointers to Themes, and test/sync tooling artifacts (all previously existing, none newly created here).
**Verification**: `find docs -name "*.md" | wc -l` (193) matches the count of unique `(./...md)` links extracted from `index.md` (193, self-reference excluded) — confirmed via `comm` diff, zero files missing.
**Follow-up (not done here)**: actual consolidation of the flagged duplicate/stub clusters is a separate task; this story only documents and indexes them.

## wiki/concepts/sitemap-coverage-contract.md

<!-- source: wiki/concepts/sitemap-coverage-contract.md -->

---
title: "Contratto di copertura sitemap: tutti i tipi di URL pubblici"
type: concept
status: active
tags: [seo, sitemap, dcp-273, contract]
created: 2026-10-26
updated: 2026-10-26
qmd: "copertura sitemap: cosa deve essere elencato seo"
---

# Copertura sitemap: cosa deve essere elencato

## Regola (DCP-273)

Un percorso è in `sitemap.xml` **se e solo se** la sua pagina risponde 200 con quel contenuto per un anonimo. La sitemap non conosce i modelli; i proprietari dei dati dichiarano i propri URL implementando `SitemapPathsContract` e taggando la classe.

## Fonti di Predict

| Tipo | URL | Fonte | Modulo |
|---|---|---|---|
| Pagine CMS | `/{lang}/{slug}` | `Page::query()` | Cms |
| Blog (post) | `/{lang}/blog/{slug}` | `ThemeArticleQueries::publishedPostSlugs()` | Blog |
| Eventi | `/{lang}/events/{slug}` | `ThemeArticleQueries::publishedEventSlugs()` | Blog |
| Mercati, risultati e rapporti | `/{lang}/predicts/{slug}`, `/{lang}/results/{slug}`, `/{lang}/reports/{slug}` | `ListPredictSitemapPathsAction` | Predict |

Le fonti che conoscono le lingue di ogni pagina implementano `SitemapLocalizedPathsContract::writtenLocales()`. Il [contratto delle date](../../../app/Contracts/SitemapLastModifiedContract.php) associa a ogni percorso con data attendibile una stringa ISO 8601. IndexNow confronta la data con l’ultimo invio. Le pagine CMS prive di una data affidabile omettono `lastmod`.

Il [contratto della ricerca](../../contracts/search-site-for-agents-action.md) limita i risultati agli URL della sitemap. Cms annuncia la ricerca nelle pagine HTML quando esiste la rotta `seo.agents.search`. I token di verifica dei motori configurati nel tenant compaiono solo in home.

## Esclusioni note

- `tests.*` — pagine di prova
- `auth.*` — accesso/registrazione (guest-only)
- `*.view` — modelli generici (rispondono 200 ma senza contenuto)
- `tickets.confirmation` — usa `?code`, dato personale
- `segnalazioni.index` — alias 301
- `segnalazione-dettaglio` — schema
- Pagine con middleware `auth`

## Per aggiungere una nuova fonte

1. Crea un'azione che implementa `SitemapPathsContract::execute()` → `list<string>` percorsi senza lingua
2. Usa la **stessa query** della rotta di dettaglio (non una copia)
3. Registra nel provider del modulo: `$this->app->tag([Azione::class], SitemapPathsContract::TAG)`
4. Verifica con test Pest: URL in sitemap → 200; URL fuori sitemap → 404 o non pubblico

## wiki/concepts/sitemap-verification-summary.md

<!-- source: wiki/concepts/sitemap-verification-summary.md -->

---
title: "Sitemap completeness — final verification summary"
type: concept
status: active
tags: [seo, sitemap, verification, dcp-166, dcp-273, dcp-274]
created: 2026-10-26
updated: 2026-10-26
---

# Sitemap completeness — final verification

## What was fixed
1. ✅ Sitemap includes blog detail URLs (`/it/blog/{slug}`) — via `ListPublishedArticlePathsAction`
2. ✅ Sitemap includes ticket detail URLs (`/it/tickets/{id}`) — via `ListPublicTicketPathsAction`
3. ✅ All sitemap sources tagged with `SitemapPathsContract::TAG` (Blog + Fixcity)
4. ✅ Folio generic blade `[container0]/[slug0]/index.blade.php` serves all detail pages
5. ✅ Blog sitemap source registered in `BlogServiceProvider::register()`
6. ✅ Fixcity sitemap source registered in `FixcityServiceProvider::register()`

## What's still missing (data-level, not code-level)

| URL | Status | Reason |
|-----|--------|--------|
| `/it/blog/una-segnalazione-utile-inizia-da-tre-informazioni` | ❌ missing | Article not published / not yet created in dev DB |
| `/it/tickets/35` | ❌ missing | Ticket not public (status not in `canViewByAll()` or `location=null`) |
| `/it/ricerca?q=test` | ❌ missing | No Folio page for `/it/ricerca` — header form posts to a 404 |
| `/it/search` | ❌ missing | No search result page exists (404) |

## Documentation created
- `Modules/Seo/docs/wiki/concepts/sitemap-coverage-contract.md`
- `Modules/Seo/docs/bmad/architecture-sitemap-completeness.md`
- `Modules/Seo/docs/bmad/planning/sitemap-completeness-plan.md`
- `Modules/Seo/docs/stories/dcp-274-sitemap-completeness-verification.story.md`
- `Modules/Fixcity/docs/wiki/concepts/sitemap-ticket-folio-routing.md`
- `Modules/Blog/docs/wiki/concepts/sitemap-blog-folio-routing.md`
- `Modules/Seo/docs/bmad/architecture-sitemap-ownership.md`
- `Themes/Sixteen/docs/wiki/concepts/folio-generic-blade-ownership.md`
- `Modules/Seo/docs/decision-log.md` (updated 2026-10-26)

## Next steps
1. Create test data: ticket 35 (public status + location), blog article (published)
2. Fix search route — create `/it/ricerca` Folio page
3. Update `SeoLinksTest.php` to pass with current data

## Verification status (2026-10-26)
- `BuildSitemapAction` reads tagged sources correctly ✓
- `BlogServiceProvider` + `FixcityServiceProvider` tag sources correctly ✓
- `ThemeArticleQueries` returns published posts/events ✓
- `BuildPublicTicketsQueryAction` returns valid Builder for public tickets ✓
- `ResolvePageAction` resolves ticket detail via `BuildPublicTicketDetailAction` ✓
- `SeoLinksTest` fails (404) — needs data for verification
EOF
echo "Verification summary doc OK"

## wiki/log.md

<!-- source: wiki/log.md -->

---
title: "log"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "log"
issues: []
discussions: []
status: active
---

## [2026-10-28] phpstan | Seo 131 -> 0 errori

- Causa: `app/Datas/*Data.php` dichiaravano `namespace Modules\Seo\Data` (cartella `Datas`): autoload PSR-4 rotto, 128 errori `class.notFound`/`mixed`. Namespace canonico ora `Modules\Seo\Datas`; test Blog-dipendente con skip. Story: [phpstan-zero-errors-seo](../stories/phpstan-zero-errors-seo.story.md)

## [2026-10-14] docs | Studio del codice e correzione degli ingressi

- Verificato: il modulo ha solo la facade `Metatag` (3 Actions + `MetatagState`) e i link di condivisione social; niente Model, migration, rotte, comandi, sitemap; nessun altro modulo lo importa. README riscritto in testa, `index.md` con mappa delle directory, 9 file `stale` (5 template Jigsaw), 5 blocchi frontmatter spurii sistemati a mano.
- Story: [2026-10-14-docs-seo-studio](../stories/docs-seo-studio.story.md). Memoria: [nota di memoria](../../../../../bashscripts/ai/wiki/memories/docs-cms-lang-tenant-seo-studio.md)

## [2026-06-10] phpstan | Modulo Seo zero errori codice

- `./vendor/bin/phpstan analyse Modules/Seo` → 0 errori codice (79 fix: expect→Assert, Pest.php, TestCase)
- Campagna: [docs/chat/2026-06-10-phpstan-modules-second-brain.md](../../../../../docs/chat/2026-06-10-phpstan-modules-second-brain.md) _(target mancante, verificato 2026-10-08)_

## [2026-06-05] docs | HackerNoon harness — tips 001-022 in wiki locale

- Stub/checklist: second-brain → canon Xot, ai-harness, [hackernoon map](../../../../../docs/wiki/concepts/hackernoon-ai-coding-tips-fixcity-map.md), [llm-wiki.txt](../../../../../bashscripts/tools/prompts/llm-wiki.txt) _(target mancante, verificato 2026-10-08)_
- GitHub: [#272](https://github.com/laraxot/base_fixcity_fila5/issues/272) / [D#273](https://github.com/laraxot/base_fixcity_fila5/discussions/273)

# Seo Wiki Log

## [2026-04-15] init | wiki bootstrap
- Struttura wiki/log.md inizializzata.
- Layer raw: tutti i file in `docs/` (eccetto `wiki/`).
- Layer wiki: `docs/wiki/` — LLM-maintained, sintesi ad alto riuso.
- Schema: `docs/.schema/WIKI_SCHEMA.md`
- Adozione moduli: `docs/project/llm-wiki-module-adoption.md`

## wiki/reference/raccolta-conoscenza.md

<!-- source: wiki/reference/raccolta-conoscenza.md -->

---
title: "Seo · Conoscenza"
type: reference
qmd: "Seo Conoscenza indice delle fonti consolidate"
tags: [wiki, reference, laraxot]
updated: 2026-12-23
---

# Seo · Conoscenza

Le sezioni conservano i testi delle fonti elencate. Le indicazioni storiche vanno confrontate con le decisioni e i contratti correnti.

- [test 2025 03 24](#root-import-test-note-69e0d7075b) · `raw/root-import/root-import-test-note.md`
- [test 2025 03 24 bb](#test-bb-storico-f3035748b4) · `raw/root-import/test-bb-storico.md`
- [Entity Name](#entity-922e32c903) · `wiki/_templates/entity.md`
- [Fix ricerca 404 — Folio page placement](#search-route-fix-2b1f429710) · `wiki/concepts/search-route-fix.md`
- [git merge conflict inventory 2026 04 28](#git-merge-conflict-inventory-537ef5e8b0) · `wiki/troubleshooting/git-merge-conflict-inventory.md`

<a id="root-import-test-note-69e0d7075b"></a>

## test 2025 03 24

Fonte `raw/root-import/root-import-test-note.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "test 2025 03 24"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "test 2025 03 24"
issues: []
discussions: []
~~~

</details>

# Test 2025 03 24

_File vuoto, nessun contenuto._


<a id="test-bb-storico-f3035748b4"></a>

## test 2025 03 24 bb

Fonte `raw/root-import/test-bb-storico.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "test 2025 03 24 bb"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "test 2025 03 24 bb"
issues: []
discussions: []
~~~

</details>

# Test 2025 03 24 Bb

_File vuoto, nessun contenuto._


<a id="entity-922e32c903"></a>

## Entity Name

Fonte `wiki/_templates/entity.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Entity Name"
type: entity
sources: ["raw/articles/source-filename.md"]
confidence: high
created: {{date}}
updated: {{date}}
tags: [person, organization, module]
related: []
status: superseded
superseded_by: ../../llm-wiki/_templates/entity.md
~~~

</details>

# {{title}}

## Summary

_One-sentence description of this entity (person, organization, module, etc.)._

## Type

_Person | Organization | Module | Technology_

## Description

_Detailed description of the entity._

## Role in Project

_How this entity relates to the project, what role it plays._

## Key Contributions

- Contribution 1
- Contribution 2

## Related Pages

- [[concept-related-1]]
- [[decision-related-2]]


<a id="search-route-fix-2b1f429710"></a>

## Fix ricerca 404 — Folio page placement

Fonte `wiki/concepts/search-route-fix.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Fix ricerca 404 — Folio page placement"
type: concept
status: active
tags: [search, folio, fix, error-doc]
created: 2026-10-26
updated: 2026-10-26
~~~

</details>

# Errore trovato con Playwright (200 OK, 2026-10-26)

`/it/ricerca?q=test` → **404 Not Found**.

Causa: il file Folio crea `pages/[container0]/ricerca/index.blade.php` ma il form invia `/it/ricerca` (route diretta senza container0/slug0). Folio non matcha.

Fix: spostato a `pages/ricerca.blade.php` (route diretta, locale `it`).

Prevenzione: quando si crea una pagina Folio per una rotta fissa, verificare che il percorso del form sia coerente con il path del file Folio.


<a id="git-merge-conflict-inventory-537ef5e8b0"></a>

## git merge conflict inventory 2026 04 28

Fonte `wiki/troubleshooting/git-merge-conflict-inventory.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "git merge conflict inventory 2026 04 28"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "git merge conflict inventory 2026 04 28"
issues: []
discussions: []
status: historical
~~~

</details>

# Git Conflict Inventory

- Date: 2026-04-28
- Owner: Modules/Seo
- Files with conflict markers: 5

## Files

- docs/README.md
- docs/getting-started.md
- docs/navigation.md
- docs/structure.md
- docs/wiki/README.md

## Notes

- Inventory generated from `rg -l "^(<<<<<<<|=======|>>>>>>>)"`.
- Use this list as a volatile coordination map; re-open each file before editing because other agents may resolve items in parallel.
