# wiki/07-test-qualita-deploy.md - wiki canonical Seo (BMAD + second brain)

5 sorgenti consolidate lossless 2026-12-29: contenuti integrali sotto heading con path originale; duplicati esatti sha256 citati senza ripetere il corpo. Backup bundle+tar fuori repo sul server Ploi.

## stories/0004-docs-organization-pilot.story.md

<!-- source: stories/0004-docs-organization-pilot.story.md -->

---
title: "[STORY] Docs organization pilot Seo"
type: story
status: done
priority: medium
created: 2026-10-08
updated: 2026-10-08
module: Seo
tags: [docs, organization, pilot, bmad, non-destructive, frontmatter, links, superseded]
qmd: "seo docs organization pilot indice canonico index.md frontmatter status superseded stale link rotti stub shared-components"
related:
  - ../../../../../bmad-output/docs-organization-audit-2026-10-08.md
  - ../index.md
  - ../../../../Themes/Meetup/docs/stories/0004-docs-organization-pilot.story.md
---

# [STORY] Docs organization pilot Seo

Fase BMAD: Build (manutenzione documentale). Artefatto cross-modulo: `bmad-output/docs-organization-audit-2026-10-08.md`.

## User Request

Ordine permanente dell'utente: tenere ordinate di continuo le cartelle `docs/` di moduli e temi. Questo giro: audit misurato (23 perimetri, 28.400 file `.md`) e due piloti completi e **non distruttivi**; Seo e' uno dei due. Vincoli: mai cancellare, spostare o rinominare; duplicati marcati `superseded`; contenuto stantio segnalato con nota datata e non riscritto.

## Analysis

Stato iniziale (203 file, misurato con `bashscripts/tools/docs/docs-organizer.py audit` sul commit precedente): frontmatter completo 1 file su 203, 55 file con blocco frontmatter spurio dentro il corpo, 5 indici in radice, 56 link rotti su 304 negli indici, 29 file duplicati nel contenuto, nessun `status` quasi ovunque.

Le famiglie, con lo scopo scoperto e non il sintomo:

1. **Blocchi frontmatter spurii (55 file).** Un generatore di frontmatter ha iniettato nel corpo, dopo un `---` (a volte dopo una riga vuota), le 8 righe del template (`title`, `type: note`, `tags: [documentation]`, `created`, `updated`, `qmd`, `issues: []`, `discussions: []`) quando il file aveva gia' frontmatter o una linea orizzontale. Il blocco non contiene informazione: rimuoverlo e' senza perdita. Il rilevatore e' attento ai blocchi di codice, cosi' gli esempi di schema in `PROJECT-STRUCTURE.md` e nei `_templates` restano.
2. **Copie con altro case o separatore.** I duplicati "byte-identical" dell'indice del 2026-09-26 oggi differiscono solo per `title`/`qmd` auto-generati dal nome file: il confronto va fatto sul corpo senza frontmatter. Canonico scelto con la regola: nome kebab minuscolo, poi minuscolo con underscore, poi maiuscolo; `README.md` batte `readme.md` (regola `theme-module-docs-readme-mandatory`).
3. **Cinque indici di radice** (`00-INDEX.md`, `00-index.md`, `INDEX.md`, `README.md`, `index.md`). `index.md` era l'unico completo (193 link, regola `docs-index-file`), ma con intestazione corrotta e voci invecchiate: tre file furono rinominati dalla normalizzazione dei nomi (`redundancy-audit-2026-05-21.md`, `git-merge-conflict-inventory-2026-04-28.md` e, in una variante del report, `git-merge-conflict-inventory.md`; la cartella `root-md-files/`) e 15 file non erano elencati.
4. **Link rotti per profondita' sbagliata.** I template wiki sono stati copiati a profondita' diversa: `../../docs/wiki/...` doveva essere `../../../../docs/wiki/...`. Il percorso corretto esiste su disco, quindi la correzione e' verificabile. Altre famiglie: case sbagliato nei nomi modulo (`../../xot/docs/readme.md`), link scritti dalla radice del modulo (`./docs/readme-en.md`).
5. **Stub con puntatore canonico morto.** 33 file `module: theme` con `canonical: ../../../Themes/docs/shared-components/...`: la cartella `Themes/docs` non esiste nel repo. Qui non ho inventato un destinatario: `status: stub` piu' commento sul puntatore.
6. **Contenuto stantio.** Verificato su disco prima di marcare: `philosophy-3.md` cita 3 file inesistenti; `structure.md` e' un dump del 2025-04-23 (9 file PHP dichiarati); `cyclomatic-complexity-report.md` generato il 2025-10-01; `dry-kiss-analysis.md` ha `[DATE]` non renderizzato; `wiki/agents.md` e `wiki/AGENTS.md` hanno `{{TYPE^}}`; `README.md` e' la concatenazione di due README con badge incoerenti. `decision-log.md` e `investigation/investigation.md` sono template vuoti (`draft`).

## Changes

Solo `laravel/Modules/Seo/docs/`, 187 file toccati (186 modificati, 1 nuovo: questa story), nessuno cancellato, spostato o rinominato. Esclusi per regola: `raw/` (immutabile), le story esistenti, i file con lock o toccati da meno di 10 minuti.

- `index.md`: indice canonico, frontmatter completo (`type: index`, `canonical: true`), legenda degli stati, voci invecchiate corrette, tutti i 205 `.md` raggiungibili, sezioni BMAD e moduli correlati.
- `00-INDEX.md`, `00-index.md`, `INDEX.md`: `status: superseded`, `superseded_by: index.md`, nota visibile sotto il frontmatter.
- 25 file `superseded` in tutto (copie di nome diverso; elenco: `grep -rl "^status: superseded" docs`). Nessun file spostato.
- Frontmatter: 50 blocchi spurii rimossi, `status` aggiunto a 186 file (`active` 119, `stub` 33, `superseded` 25, `stale` 7, `draft` 2), `updated`/`tags`/`qmd` aggiunti dove mancavano.
- Link: 81 correzioni deterministiche (case, profondita' di `../`, prefisso `./docs/`) e 4 manuali; 126 note `_(target mancante, verificato 2026-10-08)_` su link il cui bersaglio non esiste (64 file, i `superseded` esclusi).
- Stale e draft: nota datata `> Nota 2026-10-08 (docs-audit): ...` sotto il frontmatter, contenuto invariato.
- Strumento: `bashscripts/tools/docs/docs-organizer.py` (sottocomandi `audit`, `links`, `frontmatter`, `dups`, `stale`; dry-run di default).

## Verification

- Audit prima/dopo con lo stesso strumento: frontmatter completo 1/203 -> 188/205; blocchi spurii 55 -> 6 (tutti in `raw/`); duplicati di contenuto non marcati 29 -> 6 (copie in `raw/`); indici attivi in radice 4 -> 1; link rotti negli indici 56/304 -> 27/321 (bersagli inesistenti, tutti annotati); debito 408 -> 220.
- Copertura indice: 205 file `.md`, 0 non elencati, 0 link rotti in `index.md`.
- Nessuna perdita di contenuto: su `git diff -U0` ogni riga rimossa e' una riga del template spurio, una voce di `index.md` riscritta, o la vecchia versione di un link/chiave modificata nello stesso hunk.
- Il commit di sync automatico `f1a2a6d` ha gia' incluso queste modifiche; nessun commit manuale da parte mia.

## Decisions

- Canonico = `index.md` (non `00-INDEX.md`): regola `docs-index-file`, 12 perimetri su 23 hanno `index.md` come indice piu' ricco, e qui era l'unico completo. `README.md` resta l'ingresso del modulo e non e' un indice.
- Nessun rinominare dei 30 gruppi di varianti di nome (`PRD.md`/`prd.md`...): i link e gli altri agenti li citano; si marca soltanto.
- Stub `shared-components`: non ripuntati a un file "simile" in Xot; la scelta del destinatario spetta al proprietario.

## Aperto

- 27 bersagli di link che non sono mai esistiti (es. `roadmap/*.md` e `phpstan/level_*.md` citati da `roadmap.md`): decidere se creare le pagine o togliere le voci.
- Dopo la story `0005-services-to-actions-seo.story.md` (rimozione di `app/Services/MetatagService.php`) vanno riverificati `services-to-adapters-conversion.md`, `duplicate-methods-analysis.md`, `wiki/concepts/no-app-support-queueable-actions.md`: citano il file rimosso.
- `philosophy-3.md` e `philosophy-3.md` sono due documenti diversi con lo stesso nome logico; `README.md` di `docs/` va ricomposto in un solo documento.
- Il frontmatter generico (`type: note`, `tags: [documentation]`, `qmd` uguale al titolo) resta su 100+ file: arricchirlo richiede lettura di ogni file.

## GitHub

Issue: TODO (gh non installato su questa macchina)
Discussion: TODO

## stories/0007-audit-qualita.story.md

<!-- source: stories/0007-audit-qualita.story.md -->

---
title: "[STORY] Audit qualita' del modulo Seo"
type: story
status: review
priority: high
created: 2026-11-19
updated: 2026-11-19
module: Seo
issues: [64]
tags: [bmad, audit, quality, phpstan, pest, docs, dead-code]
---

# Story: audit qualita' del modulo Seo

Issue di riferimento: laraxot/base_techplanner_fila5#64.

## Obiettivo

Portare a zero i test rossi, togliere codice morto e doppioni, rendere la documentazione navigabile da un solo indice,
senza cambiare il comportamento pubblico (`/sitemap.xml`, `/robots.txt`, `seo:robots`, redirect canonici, facade `Metatag`).

## Esito

### Test (7 fallimenti iniziali, nessuno era un bug del codice di produzione)

| Test | Causa | Correzione |
|------|-------|------------|
| `CanonicalPathRedirectTest` (serve le pagine canoniche) | Usava `/it/tickets`, pagina che esiste solo nei progetti con il modulo dei ticket | Pagine presenti ovunque: `/it`, `/en`, `/it/auth/login`, `/up` |
| `RedirectToCanonicalPathTest`, `RedirectToPageAliasTest` | Casi `de`/`es`, lingue non attive in questo progetto (`en`, `it`) | Il test fissa le sue lingue in `beforeEach` |
| `SitemapDetailTemplatesTest` (articoli in sitemap) | Nessun modulo registra percorsi sotto `SitemapPathsContract::TAG` in questo progetto | Skip esplicito se nessuna sorgente e' registrata |
| `ReplaceMetatagDataActionTest` (2) | Mancava `uses(TestCase::class)`: senza provider `MetatagState` non era singleton | Aggiunto il TestCase |
| `MetatagServiceExtendedTest` | Senza TestCase (`config` non risolto) e su una classe morta | Rimosso con la classe (copertura gia' in `MetatagFacadeAdapterExtendedTest`) |

### Codice morto rimosso (nessun riferimento in `laravel/`, verificato con grep)

- `app/Services/MetatagService.php`, `app/Adapters/MetatagManager.php`: la facade usa `MetatagFacadeAdapter`.
- `app/Data/MetatagData.php`, `app/Data/SocialShareData.php`: doppioni di `app/Datas/*`; `tests/Unit/Data/*` erano copie dei test in `tests/Unit/Datas/*`.
- `app/Actions/Url/ResolvePageAliasAction.php` (+ test): sostituita da `ResolvePathAliasAction` + `SeoConfigData::pathAliases()`.
- `app/Interfaces/MetatagDataInterface.php`: sostituita da `Contracts/MetatagDataContract`.
- 5 file `*.php.lock` di un vecchio lock di sessione (2026-11-01) finiti nel repository.

`mixed` in `app/`: 28 -> 23 (rimossi con il codice morto; i restanti sono confini legittimi: dati arbitrari dei metatag, regole di validazione Filament).

### Documentazione

- Indice unico: [index.md](../index.md). Rimossi `00-INDEX.md`, `00-index.md`, `INDEX.md` (gia' `superseded`).
- `README.md` (concatenazione `stale` di due README) riscritto come presentazione breve e corretta del modulo.
- 12 file con data nel nome: rinominati (data in `created:`) o uniti/rimossi se doppioni; 15 file vuoti (solo frontmatter o segnaposto) rimossi; 2 duplicati esatti rimossi; link aggiornati.
- `services-to-adapters-conversion.md` e `PHILOSOPHY.md` allineati allo stato reale (facade -> `MetatagFacadeAdapter`).

## Verifica

- PHPStan livello max su `Modules/Seo`: 0 errori (prima e dopo).
- Pest `Modules/Seo/tests`: prima 7 falliti / 91 passati; dopo vedi report della issue #64.

## Fuori scope / da fare

- `Modules/Xot/routes/web_seo.php` e `routes/seo.php` dichiarano anch'esse `/sitemap.xml`: verificare quale rotta vince e togliere il doppione (modulo Xot).
- `docs/docs_master_index.md` e `Modules/Notify/docs/ai-agents/project-docs-index.md` puntano ancora agli indici rimossi.
- Le voci di `index.md` che puntavano a file vuoti rimossi sono rimaste come testo semplice: da potare alla prossima revisione.

## stories/0009-search-for-agents.story.md

<!-- source: stories/0009-search-for-agents.story.md -->

---
title: "STORY — Ricerca per gli agenti AI (/.well-known/search) su sottana.com"
type: story
status: done
date: 2026-12-14
owner: Seo
issue: 63
related:
  - ../adr/0004-search-for-agents-endpoint.md
  - ../contracts/search-site-for-agents-action.md
---

# Ricerca per gli agenti AI (/.well-known/search)

## Context and Problem Statement

Marco chiede di applicare https://developers.cloudflare.com/ai-search/how-to/search-for-agents/ a sottana.com per farsi
trovare meglio. Il sito non è dietro Cloudflare (DNS Hetzner): il servizio non si può attivare senza spostare il DNS.

## Decision Drivers

- Visibilità negli assistenti AI che citano le fonti; nessun contenuto nuovo da mantenere; nessuna dipendenza esterna.

## Considered Options

- Spostare il DNS su Cloudflare e attivare il servizio ([ATTESA-UMANO]: account e DNS del titolare).
- Servire la stessa convenzione da Laravel (scelta).

## Decision Outcome

Endpoint `GET|QUERY /.well-known/search` in Seo e meta `agent:*` nel head di Cms. ADR [0004](../adr/0004-search-for-agents-endpoint.md).

### Consequences

- Nessun effetto diretto su Google; utile agli agenti AI. Qualità = qualità delle pagine.

### Confirmation

- [x] `Modules/Seo/tests/Feature/Agents/SearchSiteForAgentsTest.php` 6 verdi; PHPStan 0 sui file toccati.
- [x] Dal vivo: GET, QUERY testo/JSON, 400 a query vuota, meta presenti in tutte le pagine.

## stories/promotion-without-spam.story.md

<!-- source: stories/promotion-without-spam.story.md -->

---
title: "Promozione senza spam con Seo + AI"
type: story
module: Seo
status: done
created: 2026-11-19
updated: 2026-11-19
related: [../promotion.md]
---

# Promozione senza spam con Seo + AI

**Richiesta:** il modulo Seo, con il modulo AI, pubblica in giro per il web articoli con backlink al progetto.
**Decisione:** la rete di articoli automatici su siti di terzi non si fa (link spam, rischio di sparire da Google,
pubblicazione su siti altrui senza consenso). Marco ha scelto le quattro alternative: tutte fatte.

- [x] SEO tecnico: noindex e hreflang solo nelle lingue tradotte, sitemap per lingua, IndexNow.
- [x] Report settimanale con dati citabili; numeri dal database, testo AI controllato; bozza da approvare.
- [x] Post per i canali ufficiali: bozze AI, Telegram dal sito, altri social dalla pagina di condivisione.
- [x] Outreach: contatti a mano, email AI, invio da persona, tracker dei link ottenuti.
- [x] Pannello `/seo/admin` (prima assente).
- [x] Test (13), manuale capitolo 14 con screenshot (md + pdf).

## Emerso durante il lavoro

- Le pagine de/es dei mercati non tradotti erano indicizzate con testo italiano sotto `lang="de"`.
- In ambiente locale il modulo Lang scrive nei file di traduzione le chiavi mancanti a ogni richiesta (`fix:`/segnaposto):
  utile per i traduttori, ma modifica file versionati mentre si naviga o si testa. Da valutare (issue).
- Ruoli: un utente con `super-admin` assegnato tramite `Modules\User\Models\User` non entra nei pannelli, perche' il
  login usa `Modules\Predict\Models\User` (morph diverso in `model_has_roles`). Da allineare (issue).
- La suite Cms e' rossa (448 test: helper non caricati, `uses()` mancanti): da sistemare come gli altri moduli.

## Da fare

- [ ] Report: grafico dei movimenti come immagine condivisibile.
- [ ] Mastodon/Bluesky: API gratuite, si possono pubblicare dal sito come Telegram.
- [ ] Search Console: verifica proprieta' e invio sitemap (manuale, da fare in produzione).

## testing-and-quality.md

<!-- source: testing-and-quality.md -->

---
title: "Seo: test e qualita'"
type: reference
status: active
module: Seo
tags: [seo, test, pest, phpstan, qualita]
qmd: "seo test pest phpstan level max assert expect internal arch sitemap ownership quality gate"
related:
  - ./architecture.md
  - ./stories/0007-audit-qualita.story.md
---

# Test e qualita'

## Gate

Dalla cartella `laravel/`:

```bash
./vendor/bin/phpstan analyse Modules/Seo --memory-limit=-1   # livello max, 0 errori, nessuna baseline
./vendor/bin/pest Modules/Seo/tests
```

Si usa solo Pest (mai PHPUnit diretto). Mai `RefreshDatabase` ne' `migrate:fresh`: i dati sono sacri e Seo non ha
tabelle proprie. I test del modulo stanno in `Modules/Seo/tests/`, non in `laravel/tests/`.

## Mappa dei test

| Cartella | Cosa copre |
|----------|-----------|
| `tests/Unit/Actions/` | `GenerateSocialShareLinksAction`, `Metatag/ReplaceMetatagDataAction`, `Robots/BuildRobotsTxtAction`, `Robots/RobotsSegmentsMatchHeadPolicyTest` (ogni segmento chiuso in `robots.txt` e' `noindex` nel `<head>` di Cms), `Url/NormalizeLocalizedPathAction`, `Url/ResolvePathAliasAction` |
| `tests/Unit/Adapters/`, `Facades/` | `MetatagFacadeAdapter` e facade `Metatag` |
| `tests/Unit/Datas/` | `MetatagData`, `SeoConfigData`, `SocialShareData` |
| `tests/Unit/Http/Middleware/` | `RedirectToCanonicalPath`, `RedirectToPageAlias` |
| `tests/Unit/Filament/Widgets/` | `SocialShareWidget` (fixture `tests/Fixtures/ExposedSocialShareWidget.php`) |
| `tests/Unit/Providers/` | `SeoProvidersTest` |
| `tests/Unit/Architecture/SitemapOwnershipTest.php` | solo Seo costruisce la sitemap; `Modules/Seo/app` importa solo Seo, Xot, Cms |
| `tests/Feature/` | `CanonicalPathRedirectTest`, `MetatagFacadeAdapterTest`, `SitemapDetailTemplatesTest`, `WriteRobotsTxtCommandTest`, `IndexNow/IndexNowTest` |
| `tests/Arch/debt.php` | debito dichiarato dei test di architettura |

`tests/TestCase.php` imposta la configurazione con `config()->set()` (non con `$this->app['config']`, che e' `mixed`
senza Larastan); `tests/Support/FakeTenantSeoConfig.php` sostituisce la configurazione del tenant.

## PHPStan livello max: le regole che hanno portato a 0 errori

Il livello max (bleedingEdge) analizza anche i test, senza `ignoreErrors` ne' baseline. Cause radice chiuse:

1. **Pest `method.internalClass`**: `expect()`, `->with()`, `uses()->group()` toccano API `@internal` di Pest
   (`Pest\Mixins\Expectation`). Fix: asserzioni con `PHPUnit\Framework\Assert`, `foreach` al posto dei dataset,
   `tests/Pest.php` senza `uses()` ne' `group()`. Pest resta Pest: cambia solo il modo di asserire.
2. **Sitemap delle pagine CMS**: `Page::query()` tipizzato come union senza `get()`; ristretto a `Builder<Page>`.
3. **`Safe\preg_replace` e `__()`** restituiscono `array|string`: cast con `SafeStringCastAction`.
4. **`view-string` sui widget**: assegnazione con `@phpstan-var view-string` nel costruttore.
5. **Tag PHPMD nel PHPDoc**: `@SuppressWarnings(PHPMD.StaticAccess)` dava `phpDoc.parseError`; PHPStan non lo
   interpreta, quindi non va scritto come PHPDoc strutturato.

Un exit code 1 sul modulo puo' venire da un `ignoreErrors` obsoleto in `phpstan.neon` (file dell'utente), non dal
codice di Seo.

## Quando si tocca il codice

- `declare(strict_types=1);` in ogni file PHP; ogni classe o metodo toccato porta nel docblock un `@see` verso la pagina di
  `docs/` che spiega cosa fa (qui: `adr/0002-search-engine-presence.md`, `contracts/*.md` e le pagine di questa cartella).
- Il comportamento verificabile delle Action esterne (IndexNow) e' fissato in [contracts/](./contracts/README.md); le
  invarianti con `group` si lanciano con `vendor/bin/pest Modules/Seo/tests --group=<ID>`.
- Gate di una modifica solo `.md`: PHPStan e Pest non si applicano; si verificano link e marcatori di conflitto.
- Con piu' agenti al lavoro sullo stesso file PHP: `bash bashscripts/lock/{check,lock,unlock}.sh laravel/Modules/Seo/app/...`.
- Gate completo da `laravel/` (`composer go`): PHPStan sul modulo, Pest, PHPMD, `view:cache`, PHPInsights (gli stili
  residui non bloccano).
