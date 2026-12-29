# adr/README.md - wiki canonical Seo (BMAD + second brain)

6 sorgenti consolidate lossless 2026-12-29: contenuti integrali sotto heading con path originale; duplicati esatti sha256 citati senza ripetere il corpo. Backup bundle+tar fuori repo sul server Ploi.

## adr/0000-template.md

<!-- source: adr/0000-template.md -->

---
status: proposed
date: YYYY-MM-DD
decision-makers: []
---

# ADR — <decisione in una riga>

## Contesto e problema

Quale fatto verificato rende necessaria la decisione? Chiudi con la domanda a cui risponde.

## Driver della decisione

- <vincolo, rischio o obiettivo>

## Alternative considerate

- <opzione e motivo per cui è seria>
- <opzione e motivo per cui è seria>

## Decisione

Scelta: **<opzione>**, perché <driver principale>.

## Conseguenze

- Positiva: <effetto>
- Negativa/debito: <effetto>

## Conferma

Indica test, static check o controllo ripetibile che dimostra il rispetto della decisione.

## adr/0001-robots-disallow-subset-of-head-noindex.md

<!-- source: adr/0001-robots-disallow-subset-of-head-noindex.md -->

---
title: "ADR — robots.txt chiude solo aree già noindex nel <head>: due elenchi, uno contenuto nell'altro"
type: decision
status: accepted
decision-makers: [team Laraxot]
module: Seo
tags: [adr, seo, robots, noindex, cms]
created: 2026-11-24
updated: 2026-11-26
related:
  - ../../app/Actions/Robots/BuildRobotsTxtAction.php
  - ../../../Cms/app/Actions/Head/ResolveRobotsPolicyAction.php
  - ../../tests/Unit/Actions/Robots/RobotsSegmentsMatchHeadPolicyTest.php
---

# ADR: `robots.txt` chiude solo aree che il `<head>` dichiara già `noindex`

## Contesto

- Un `Disallow` in `robots.txt` impedisce al crawler di **leggere** la pagina, quindi anche il suo `meta robots noindex`.
  Una pagina chiusa ma linkata da fuori finisce nell'indice come URL «senza descrizione».
- Il `Disallow` non vale per le copie con la lingua scritta diversamente e non toglie dall'indice una pagina già nota:
  l'esclusione vera è il `noindex` del `<head>`, deciso da Cms `ResolveRobotsPolicyAction` (`HIDDEN_SEGMENTS`).
- `BuildRobotsTxtAction::PRIVATE_SEGMENTS` (`auth`, `area-personale`, `dashboard`, `notifications`, `profile`) chiude in
  ogni lingua le aree riservate che non hanno nulla da indicizzare, più `/admin` e `/*/admin` dei pannelli Filament.

Domanda: unificare i due elenchi o tenerli separati?

## Driver della decisione

- Un `Disallow` impedisce di leggere il `meta robots noindex` della pagina: chiudere e nascondere la stessa pagina la lascia nell'indice come URL «senza descrizione».
- Le aree riservate che rispondono con un reindirizzamento al login non devono consumare scansioni.
- L'esclusione dall'indice ha un solo proprietario, il `<head>` (Cms `ResolveRobotsPolicyAction`); `robots.txt` (Seo) deve restarne un sottoinsieme, e la dipendenza Seo verso Cms e' ammessa da `SEO_ALLOWED_MODULES`.

## Decisione

- Due elenchi separati, con un vincolo: ogni segmento chiuso in `robots.txt` deve essere anche `noindex` nel `<head>`
  (`PRIVATE_SEGMENTS` ⊆ `HIDDEN_SEGMENTS`). Il `<head>` può nasconderne di più (`coming-soon`, `preview-content`) senza
  chiuderli ai crawler, così il `noindex` resta leggibile.
- `robots.txt` è dinamico (`BuildRobotsTxtAction`, rotta `seo.robots`) e chiude con `Sitemap: <url assoluto>`; il comando
  `seo:robots` (`WriteRobotsTxtCommand`, lanciato a ogni deploy) scrive lo stesso contenuto in `public/robots.txt`: con
  un server web che cerca prima il file statico e ricade su Laravel con `error_page 404`, la rotta arriverebbe con stato
  404 e Google ignorerebbe il file, sitemap compresa.

## Alternative scartate

- Un elenco unico usato da entrambi: le pagine `noindex` diventerebbero anche `Disallow`, e il crawler non leggerebbe più
  il `noindex` che le toglie dall'indice.
- Solo `noindex`, niente `Disallow`: i crawler sprecano scansioni su aree riservate che rispondono redirect al login.
- `robots.txt` statico scritto a mano nel `public/` del progetto: perde le lingue configurate e la sitemap col dominio
  giusto (il file in `public/` è generato dal comando, non scritto a mano).

## Conseguenze

- Pro: le aree riservate non si scansionano e non finiscono nell'indice come URL vuote.
- Contro: due costanti in due moduli (Seo e Cms) da tenere allineate a mano; il test lo impone in una direzione sola.

## Stato attuale

Misurato il 2026-11-26 leggendo il repository (nessun test eseguito):

- **Il comando non gira al deploy.** La Decisione dice che `seo:robots` e' «lanciato a ogni deploy»; `rg -n robots deploy.sh` dalla radice non trova nulla (nel deploy c'e' solo `seo:indexnow`, riga 229).
- **Il file servito dal sito e' scritto a mano.** `public_html/robots.txt` (ultima modifica in git `f80c98f980`, 2026-11-19) ha 50 righe `Disallow`, `Sitemap: https://fixcity.eu/sitemap.xml` alla riga 114 e non chiude `/{lang}/notifications` ne' `/{lang}/profile`,
  che `BuildRobotsTxtAction::PRIVATE_SEGMENTS` chiude. Chiude invece `/{lang}/tests`, `/{lang}/learn` e altre aree di sviluppo che l'Action non conosce.
  L'Action e la rotta `seo.robots` esistono, ma quale dei due arrivi a un crawler dipende dalla configurazione del web server, che il repository non contiene.
- **Quindi il vincolo `PRIVATE_SEGMENTS` ⊆ `HIDDEN_SEGMENTS` protegge l'output dell'Action, non il file in `public_html`.** Per il file statico esiste solo `Modules/Fixcity/tests/Feature/Pages/SeoLinksTest.php` (nessuna URL della sitemap bloccata dal file, stesse aree chiuse in ogni lingua).
- Decisione umana aperta: far scrivere il file al deploy (`php artisan seo:robots` con `--path` verso `public_html/robots.txt`) oppure dichiarare il file statico la sorgente e ridurre l'Action alla sola rotta di riserva.

## Conferma

- `cd laravel && vendor/bin/pest Modules/Seo/tests/Unit/Actions/Robots/RobotsSegmentsMatchHeadPolicyTest.php` (group `SEO-ROBOTS-INV-4`): fallisce se un segmento di `PRIVATE_SEGMENTS` non e' in `ResolveRobotsPolicyAction::HIDDEN_SEGMENTS`.
- `vendor/bin/pest Modules/Seo/tests/Unit/Actions/Robots/BuildRobotsTxtActionTest.php Modules/Seo/tests/Feature/WriteRobotsTxtCommandTest.php`:
  ogni area chiusa in ogni lingua, sitemap assoluta, file scritto uguale alla rotta (contratto [BuildRobotsTxtAction](../contracts/build-robots-txt-action.md)).
- `vendor/bin/pest Modules/Fixcity/tests/Feature/Pages/SeoLinksTest.php`: vale per il file statico di `public_html`.
- Non verificato da nessuna parte: che il deploy produca il file; vedi «Stato attuale».

## adr/0002-search-engine-presence.md

<!-- source: adr/0002-search-engine-presence.md -->

---
qmd: "adr presenza motori di ricerca indexnow bing sitemap robots sameAs verifica search console llms.txt motori ai"
title: "ADR — Presenza nei motori di ricerca: sitemap dichiarata, IndexNow, identità dell'entità, niente file per l'AI"
type: decision
module: Seo
status: accepted
decision-makers: [team Laraxot]
created: 2026-11-19
updated: 2026-11-26
issues:
  - "progetto ospite #736"
  - "progetto ospite #738"
tags: [adr, seo, indexnow, schema-org, motori-ai]
---

# ADR: presenza nei motori di ricerca

## Contesto

Un sito può essere ben fatto e non esistere per i motori. Prima di salire in una pagina dei risultati bisogna esserci:
le pagine vanno **scoperte**, **indicizzate** e **riconosciute** come appartenenti a un'entità precisa (il sito, il suo
nome, i suoi profili ufficiali).

Fatti da cui parte la decisione:

- Google: le funzioni AI di Search (AI Overviews, AI Mode) usano lo stesso indice e gli stessi sistemi di ranking della
  ricerca classica. Una pagina deve essere indicizzata e idonea allo snippet; non servono file per l'AI, markup speciale
  o Markdown («Google Search itself doesn't use them»). I dati strutturati non sono necessari per l'AI ma restano utili
  per i risultati avanzati. Fonte: Google Search Central, *Optimizing your website for generative AI features on Google
  Search* e *AI features and your website*.
- IndexNow: un invio (`POST` JSON con `host`, `key`, `keyLocation`, `urlList`, al massimo 10.000 URL) viene condiviso
  da tutti i motori aderenti (Bing, Yandex, Seznam, Naver…). La chiave è pubblica: sta in `/{chiave}.txt` e serve a
  dimostrare che le URL sono del sito. Codici: 200 ricevute, 202 chiave in verifica, 403 chiave non valida, 422 URL di
  un altro host, 429 troppi invii. Fonte: indexnow.org/documentation. Google non aderisce.
- La ricerca di ChatGPT e Copilot si appoggia all'indice di Bing: essere in Bing in fretta conta anche per i motori AI.
- `robots.txt` senza riga `Sitemap:` costringe Bing e gli altri motori a scoprire la sitemap da soli; Google la riceve
  comunque da Search Console.
- Il JSON-LD della home pubblicava `Organization` con solo nome, URL e logo. `description` e `sameAs` (i profili
  ufficiali) sono i dati con cui un motore lega un nome a un'entità e la distingue da omonimi.


## Driver della decisione

- Una pagina deve essere scoperta, indicizzata e riconosciuta come parte di un'entita' prima di poter salire nei risultati: ogni segnale (sitemap, robots, IndexNow, JSON-LD) deve avere un solo proprietario, il modulo Seo, e non contraddirsi con quelli del tema o di Cms.
- Le date inviate ai motori devono essere vere: una `<lastmod>` uguale per tutte le pagine viene ignorata.
- Il costo di invio deve restare basso: solo URL nuove o cambiate (IndexNow chiede di evitare gli invii ripetuti, 429).
- Per i motori AI non c'e' un canale proprio: Google dichiara che usa lo stesso indice, quindi si investe nelle pagine e non in file dedicati.

## Decisione

1. **Sitemap dichiarata** in `robots.txt` con URL assoluto. Il `robots.txt` dinamico del modulo
   (`BuildRobotsTxtAction`) la dichiara già con `url()`; un `robots.txt` statico del progetto la scrive col suo dominio.
2. **IndexNow** nel modulo Seo:
   - chiave nella configurazione Seo del tenant (`indexnow_key`, `SeoConfigData::indexNowKey()`); vuota = spento;
   - `GET /{chiave}.txt` → `ServeIndexNowKeyAction`, 404 per ogni chiave diversa;
   - `SubmitIndexNowAction` invia a `api.indexnow.org` solo URL dell'host del sito, a blocchi da 10.000
     ([contratto](../contracts/submit-index-now-action.md));
   - `php artisan seo:indexnow` invia le URL della sitemap **nuove o cambiate** (`<lastmod>` più recente dell'ultimo
     invio; stato URL => data in `storage/app/seo/indexnow-submitted.json`); `--all`, `--url=`, `--dry-run`. Gira a
     ogni deploy, a sito online.
   - `<lastmod>` in sitemap solo con date vere, da `SitemapLastModifiedContract` (#736).
3. **Identità dell'entità** (Xot `MetatagData`, Cms `BuildHeadSchemaAction`): in home `Organization` riceve
   `description` (la descrizione del sito) e `sameAs` (link social + `same_as` del tenant, solo URL https validi); un
   segnaposto non diventa un profilo dichiarato.
4. **Verifica dei motori**: `google_site_verification`, `bing_site_verification`, `yandex_verification` nel
   `metatag` del tenant diventano i meta di verifica in home, solo se valorizzati. La verifica via DNS resta preferibile
   (copre tutto il dominio e non dipende dal codice): i meta servono quando il DNS non è sotto controllo.
5. *(2026-12-14: la ricerca per agenti `/.well-known/search` è ammessa dall'[ADR 0004](0004-search-for-agents-endpoint.md); `llms.txt` resta escluso.)* **Niente `llms.txt`** né altri file per l'AI: Google dichiara di non usarli e per gli altri motori non c'è uno
   standard. Si investe in pagine indicizzabili, veloci e con contenuto originale.

## Alternative scartate

- **Reinviare tutta la sitemap a ogni deploy**: IndexNow chiede URL nuove o cambiate; invii ripetuti delle stesse URL
  rischiano il 429 e non accelerano nulla. Si invia solo il nuovo; `--all` resta per i casi eccezionali (cambio di dominio).
- **Hook su ogni modello che cambia** (segnalazioni, articoli): più tempestivo, ma lega Seo ai moduli che lo usano o
  obbliga ciascuno a ricordarsene. La sitemap è già il punto in cui ogni modulo dichiara le sue pagine
  (`SitemapPathsContract`): l'invio la legge e resta agnostico. Un invio per evento si può aggiungere sopra.
- **Chiave IndexNow in `.env`**: la chiave è pubblica per protocollo; in configurazione del tenant è versionata con il
  dominio a cui appartiene e non va ricordata a ogni server.
- **`lastmod` inventato**: una data uguale per tutto (oggi) fa ignorare il campo ai motori. Da #736 le fonti che hanno
  una data vera la danno con `SitemapLastModifiedContract` (segnalazioni e articoli: `updated_at`); le pagine CMS restano
  senza `<lastmod>` perché la data del file JSON cambia a ogni checkout e non dice quando è cambiato il contenuto.
- **`llms.txt`**: costo basso ma valore non dimostrato; si rivaluta se un motore lo adotta pubblicamente.

## Conseguenze

- Una pagina nuova arriva a Bing (e quindi a ChatGPT/Copilot), Yandex, Seznam e Naver al deploy successivo, senza
  aspettare il crawler. Per Google contano la sitemap inviata da Search Console e i link interni.
- L'invio non dice che la pagina verrà indicizzata: conferma solo la ricezione. Si misura in Bing Webmaster Tools e
  Search Console (copertura dell'indice), non nel log del deploy.
- I profili ufficiali e i token di verifica sono dati del tenant: finché non ci sono, le proprietà non compaiono.
- Le pagine restano la leva principale: indicizzabili, veloci (Core Web Vitals) e con contenuto che risponde a una
  domanda reale. Questo ADR mette il sito in condizione di essere trovato, non di salire da solo.

## Stato attuale

Letto dal codice il 2026-11-26 (nessun test eseguito):

- **`<lastmod>` delle pagine CMS.** Questo ADR dice che restano senza `<lastmod>` (alternativa «`lastmod` inventato»); l'ADR [0003](0003-sitemap-built-in-seo-fed-by-tagged-sources.md) e il codice dicono il contrario:
  `BuildSitemapAction::lastModified(Page)` (riga 143) legge `updated_at` della pagina e lo scrive come `Y-m-d` (riga 109). Il docblock della classe («Niente `lastmod`») e' rimasto indietro.
  In pratica solo le pagine il cui JSON ha `updated_at` al primo livello ne hanno una: su 115 file in `config/local/fixcity/database/content/pages` sono 4 (`home.json`, `auth/login.json`, `auth/auth.register.json`, `tests/tests.eventi.json`);
  le ultime tre sono fuori dalla sitemap per le regole di indicizzabilita'. Resta la home, con `updated_at` 2026-10-23 mentre `home.json` e' cambiato in git il 2026-11-12: il suo `<lastmod>` e' vecchio. Da decidere se togliere la data dal JSON o aggiornarla a ogni modifica.
- La chiave IndexNow e' configurata per il tenant (`config/local/fixcity/seo.php` riga 26) e `deploy.sh` riga 229 lancia `seo:indexnow`: l'invio e' acceso.
- Il test di Seo che registra una fonte taggata annuncia in un commento che «questo progetto non lo fa per Blog»: non e' piu' vero, `BlogServiceProvider.php` riga 32 registra il tag.

## Conferma


- `cd laravel && vendor/bin/pest Modules/Seo/tests/Feature/IndexNow/IndexNowTest.php`: file della chiave solo per la chiave
  configurata, invio solo di URL dell'host a `api.indexnow.org` a blocchi da 10.000, niente invio senza chiave, reinvio di
  una URL della sitemap solo se il suo `<lastmod>` è più recente. Le singole regole hanno un group: vedi i contratti
  [SubmitIndexNowAction](../contracts/submit-index-now-action.md) e [ServeIndexNowKeyAction](../contracts/serve-index-now-key-action.md).
- `vendor/bin/pest Modules/Seo/tests/Unit/Actions/Robots/BuildRobotsTxtActionTest.php`: `robots.txt` dichiara la sitemap
  con URL assoluto.
- Solo revisione: che nessuno aggiunga `llms.txt` o altri file "per l'AI", e che `sameAs` e i meta di verifica restino
  condizionati ai dati del tenant (codice in Xot e Cms, fuori da questo modulo).

## adr/0003-sitemap-built-in-seo-fed-by-tagged-sources.md

<!-- source: adr/0003-sitemap-built-in-seo-fed-by-tagged-sources.md -->

---
title: "ADR — La sitemap la costruisce solo Seo; i moduli le danno i percorsi con un contratto taggato"
type: decision
status: accepted
decision-makers: [team Laraxot]
module: Seo
tags: [adr, seo, sitemap, contracts, container-tag, dipendenze]
created: 2026-11-24
updated: 2026-11-26
related:
  - ../../app/Contracts/SitemapPathsContract.php
  - ../../app/Contracts/SitemapLastModifiedContract.php
  - ../../app/Actions/Sitemap/BuildSitemapAction.php
  - ../../tests/Unit/Architecture/SitemapOwnershipTest.php
---

# ADR: la sitemap la costruisce solo Seo, i moduli le passano i percorsi con un contratto taggato

## Contesto

- `/sitemap.xml` deve elencare le pagine CMS e anche le pagine di dettaglio che appartengono ad altri moduli (articoli
  del Blog, segnalazioni, eventi), in tutte le lingue, con gli hreflang.
- Errori già commessi e ricordati in `tests/Unit/Architecture/SitemapOwnershipTest.php`: la classe che costruisce la
  sitemap messa nel modulo del progetto ospite, e una bozza di sitemap in Seo che importava i modelli di Blog per
  elencare gli articoli.
- Seo è un modulo condiviso: se importa i modelli dei moduli che lo usano, ogni progetto si porta dietro moduli che non ha.

Domanda: come fa la sitemap a contenere le pagine di altri moduli senza che Seo li conosca?

## Driver della decisione

- Seo installabile senza Blog/Fixcity/altri moduli di dominio.
- Un solo builder (`BuildSitemapAction`) per sitemap e IndexNow, niente elenchi URL duplicati.
- Estensione per tag di container: un modulo spento non lascia classi fantasma in config.

## Decisione

- Solo Seo costruisce la sitemap: `app/Actions/Sitemap/BuildSitemapAction.php`, rotta `seo.sitemap` in `routes/web.php`.
- Un modulo che ha URL di dettaglio implementa `Modules\Seo\Contracts\SitemapPathsContract` (percorsi senza lingua) e,
  se ha date vere, `SitemapLastModifiedContract`; si registra nel **proprio** service provider con il tag
  `SitemapPathsContract::TAG` (esempio: `Modules/Blog/app/Providers/BlogServiceProvider.php`).
- Seo può importare solo `Modules\Seo`, `Modules\Xot`, `Modules\Cms` (`SEO_ALLOWED_MODULES` nel test). Allungare la
  lista è una decisione di architettura, non una comodità.
- La stessa sorgente serve anche `seo:indexnow`, che legge la sitemap per sapere quali URL inviare.

## Alternative scartate

- Seo che interroga i modelli dei moduli (Blog, segnalazioni): dipendenza al contrario, Seo non installabile senza di loro.
- Sitemap scritta dal modulo del progetto ospite: ogni progetto la riscrive e la regola `noindex` del `<head>` (Cms
  `ResolveRobotsPolicyAction`) non viene applicata in modo uniforme.
- Configurazione con l'elenco delle classi sorgente: un modulo disattivato lascerebbe una classe inesistente in config;
  con il tag, il modulo che non c'è semplicemente non si registra.
- `spatie/laravel-sitemap` con crawler: scansiona il sito in produzione e trova anche pagine che non vanno indicizzate.

## Conseguenze

- Pro: un modulo nuovo entra in sitemap (e in IndexNow) implementando un'interfaccia, senza toccare Seo.
- Contro: un modulo che si dimentica il tag non compare in sitemap, senza errori.
- `<lastmod>` viene da due fonti: `updated_at` scritto nel JSON della pagina CMS (`Y-m-d`, mai la data del file) e la
  stringa ISO 8601 delle sorgenti che implementano `SitemapLastModifiedContract`. Una sorgente senza data vera non la
  inventa: niente `<lastmod>`.

## Conferma

- `cd laravel && vendor/bin/pest Modules/Seo/tests/Unit/Architecture/SitemapOwnershipTest.php`: fallisce se una classe
  fuori da Seo usa `Spatie\Sitemap` o dichiara `BuildSitemapAction`, o se `Modules/Seo/app` importa un modulo diverso da
  Seo, Xot, Cms.
- `vendor/bin/pest Modules/Seo/tests/Feature/IndexNow/IndexNowTest.php` (test «resends a sitemap url only when its
  lastmod is newer…», group `SEO-SITEMAP-INV-4`) registra una sorgente di prova con il tag e ne legge i percorsi e le date.
- `vendor/bin/pest Modules/Seo/tests/Feature/SitemapDetailTemplatesTest.php` (group `SEO-SITEMAP-INV-1..3`): la sitemap risponde, esclude i modelli di dettaglio, include i percorsi di Blog taggati.
  Contratto: [BuildSitemapAction](../contracts/build-sitemap-action.md).
- Non provato: che un modulo senza tag resti fuori e che `<lastmod>` manchi quando la fonte non ha una data (INV-5 del contratto).

## adr/0004-search-for-agents-endpoint.md

<!-- source: adr/0004-search-for-agents-endpoint.md -->

---
title: "ADR — Ricerca per gli agenti AI su /.well-known/search, servita da Laravel"
type: decision
status: accepted
decision-makers: [team Laraxot]
module: Seo
tags: [adr, seo, agenti-ai, well-known, query, cloudflare, motori-ai]
created: 2026-12-14
updated: 2026-12-14
supersedes: "0002, punto 5 (solo per la ricerca per agenti; llms.txt resta escluso)"
related:
  - ./0002-search-engine-presence.md
  - ../contracts/search-site-for-agents-action.md
  - ../../app/Actions/Agents/SearchSiteForAgentsAction.php
  - ../../tests/Feature/Agents/SearchSiteForAgentsTest.php
  - ../stories/0009-search-for-agents.story.md
---

# ADR: ricerca per gli agenti AI su `/.well-known/search`, servita da Laravel

## Contesto

L'ADR [0002](0002-search-engine-presence.md) escludeva i file «per l'AI» (`llms.txt`) perché nessun motore li aveva
adottati, con l'impegno di rivalutare se uno lo avesse fatto. Nel 2026 Cloudflare ha pubblicato «Search for Agents»: un
endpoint `/.well-known/search` che restituisce passaggi del sito in Markdown (non risposte generate), annunciato agli
agenti con quattro meta (`agent:instructions`, `agent:endpoint`, `agent:method`, `agent:documentation`), interrogabile in
`GET ?q=` o con il metodo HTTP `QUERY` (RFC 10008). Il percorso e i meta sono una convenzione di Cloudflare, non uno
standard IETF; `QUERY` lo è. Il servizio Cloudflare richiede che il dominio passi da Cloudflare; i siti dei tenant
(sottana.com: DNS Hetzner, nginx) non ci passano.

## Driver della decisione

- Gli assistenti e gli agenti AI (ChatGPT, Claude, Perplexity, agenti di ricerca) leggono il sito per rispondere a chi
  chiede «chi fa la radioprotezione a Treviso?»: un accesso rapido e pulito al contenuto aumenta la probabilità di essere
  citati come fonte.
- Una convenzione pubblicata da un'infrastruttura che serve una grande parte del web è un'adozione concreta, diversa da
  `llms.txt`.
- Nessun contenuto nuovo da mantenere: si cerca nelle stesse pagine CMS indicizzabili.
- Nessuna dipendenza dal DNS o da un account esterno.

## Decisione

Seo serve `/.well-known/search` con `SearchSiteForAgentsAction`, alla radice del sito, senza middleware `web` (niente
sessione, cookie, CSRF). Cerca **solo nelle URL della sitemap** (stessa fonte di verità per `noindex`, alias, lingue),
ritorna Markdown nel formato di Cloudflare (`# Search results for: "…"`, una `##` per risultato con `(score: x.xxx)`,
`Source: <URL assoluto>`, passaggio con il contesto, `---` fra i risultati), `X-Robots-Tag: noindex`. Ranking lessicale:
radici delle parole, peso IDF, bonus del titolo; nessun modello. Cms annuncia l'endpoint con i quattro meta `agent:*` in
ogni pagina, solo se la rotta `seo.agents.search` esiste. `llms.txt` resta escluso.

## Alternative scartate

- **Spostare il DNS su Cloudflare e attivare il servizio**: indice vettoriale migliore, ma decisione e account del
  titolare del dominio, costo a consumo, e una dipendenza in più. Resta possibile: basta togliere la rotta e lasciare che
  Cloudflare inietti i meta.
- **Ricerca semantica con embedding**: per 30 pagine il ranking lessicale con IDF basta; un modello aggiunge costo e
  latenza senza dati per dimostrare il guadagno.
- **`llms.txt`**: resta senza adozione dichiarata dai motori.

## Conseguenze

- Google non usa questo endpoint: non cambia il ranking su Google. Serve agli agenti AI che lo scoprono dai meta.
- Il risultato è buono quanto il contenuto delle pagine: pagine chiare con domande e risposte rendono passaggi utili.
- Ogni richiesta costruisce la sitemap e legge le pagine (circa il costo di avvio dell'app); con molte più pagine servirà
  una cache.

## Conferma

- `cd laravel && vendor/bin/pest Modules/Seo/tests/Feature/Agents/SearchSiteForAgentsTest.php` (group `SEO-AGENTS-INV-1..6`).
- Dal vivo: `curl --get https://sottana.com/.well-known/search --data-urlencode "q=strims veterinari"`.

## adr/README.md

<!-- source: adr/README.md -->

---
title: "ADR del modulo Seo"
type: index
tags: [adr, decisioni, seo]
created: 2026-11-18
updated: 2026-12-08
---

# ADR del modulo Seo

Il **perché** di come Seo rende il sito trovabile: sitemap e `robots.txt` dinamici, IndexNow, nessun file "per l'AI",
una sitemap che Seo costruisce senza conoscere i moduli che la alimentano, e due elenchi (`Disallow` e `noindex`) che
sembrano duplicati ma non vanno fusi.

Leggili prima di: aggiungere pagine di un modulo alla sitemap, toccare `robots.txt` o le regole `noindex`, aggiungere un
servizio verso i motori di ricerca, o importare un altro modulo da `Modules/Seo/app`.

Formato (frontmatter `type: decision`, nome file `NNNN-argomento.md` senza date; sezioni `Contesto`, `Driver della decisione`, `Decisione`, `Alternative scartate`, `Conseguenze`, `Conferma`) e regole:
[0012-behavioral-contract-governance](../../../Xot/docs/adr/0012-behavioral-contract-governance.md).
Le promesse delle Action stanno nei [contratti](../contracts/README.md), non qui.

## Indice

- [Presenza nei motori di ricerca](0002-search-engine-presence.md) — sitemap dichiarata, IndexNow per le URL nuove, identità dell'entità, niente `llms.txt`.
- [La sitemap la costruisce solo Seo, alimentata da sorgenti taggate](0003-sitemap-built-in-seo-fed-by-tagged-sources.md) — `SitemapPathsContract` + tag; stessa fonte per IndexNow (**substantive**).
- [Ricerca per gli agenti AI su /.well-known/search](0004-search-for-agents-endpoint.md) — convenzione «Search for Agents» di Cloudflare servita da Laravel, solo URL della sitemap; meta `agent:*` dal head di Cms.
- [robots.txt chiude solo aree già noindex nel head](0001-robots-disallow-subset-of-head-noindex.md) — `PRIVATE_SEGMENTS` ⊆ `HIDDEN_SEGMENTS`, perché un `Disallow` nasconde il `noindex`.

## Stato di copertura

Aggiornato il 2026-11-26: 3 ADR, tutti con le sei sezioni e la «Conferma». Due hanno una sezione «Stato attuale» perche' il codice o il repository contraddicono la Decisione.

| ADR | Conferma automatica oggi | Stato attuale |
|---|---|---|
| 0001 robots-disallow-subset-of-head-noindex | Group `SEO-ROBOTS-INV-1..5`; `RobotsSegmentsMatchHeadPolicyTest` | Il deploy non lancia `seo:robots` e il file in `public_html/robots.txt` e' scritto a mano: decisione umana aperta |
| 0002 search-engine-presence | Group `SEO-INDEXNOW-*`; `BuildRobotsTxtActionTest` (sitemap dichiarata). Nessuna conferma automatica per «niente `llms.txt`», `sameAs` e meta di verifica (solo revisione; codice in Xot e Cms) | `<lastmod>` delle pagine CMS: l'ADR dice assente, il codice lo scrive per le pagine con `updated_at` (oggi la home) |
| 0003 sitemap-built-in-seo-fed-by-tagged-sources | `SitemapOwnershipTest` (arch); group `SEO-SITEMAP-INV-1..4` | — |

<!-- harness:owner-map:v1 -->

## Harness: ownership, evidenza e recupero (2026-11-27)

Owner: **Modules/Seo** (repository Git `module_seo_fila5`, potenzialmente indipendente). Ogni decisione su codice, dominio o tema di questo package sta in questa cartella; il root registra soltanto i vincoli di composizione. Un ADR richiede una scelta reale, difficile da invertire, con alternative e conseguenze, più una **Conferma** ripetibile (oppure la dichiarazione esplicita che manca). Non creare ADR fittizi per riempire un indice e non sostituire quelli esistenti. Ogni promessa nuova richiede riscontro nel codice owner e prova Pest o browser.

Riferimenti: [decisione harness del progetto](https://github.com/festionali/base_restaurant_fila5/blob/dev/docs/adr/harness-adoption.md) · [esecuzione dell'harness](https://github.com/festionali/base_restaurant_fila5/blob/dev/.harness/README.md) · [Xot ADR 0018, harness](https://github.com/festionali/base_restaurant_fila5/blob/dev/laravel/Modules/Xot/docs/adr/0018-agent-harness.md) · [Xot ADR 0012, governance dei contratti](https://github.com/festionali/base_restaurant_fila5/blob/dev/laravel/Modules/Xot/docs/adr/0012-behavioral-contract-governance.md) · [confine LaravelDay/harness Xot](https://github.com/laraxot/module_xot_fila5/blob/dev/docs/adr/0042-laravel-day-harness-adoption-boundary.md) · [issue #95](https://github.com/festionali/base_restaurant_fila5/issues/95) · [contratti del package](../contracts/README.md).

- **BMAD**: la Story dell'owner è il Task Contract; prima di cambiare una decisione o una promessa fissa `scope`, `must_not_change`, `evidence`, `approval_required` nei task rischiosi.
- **Verifica**: `php .harness/bin/verify` dalla root controlla solo la struttura; la prova funzionale (Pest dell'owner, browser E2E) è separata. Senza group Pest o con suite non eseguita lo stato è **NON DIMOSTRATO**, mai PASS presunto.
- **ECC**: un indice con marker di merge è invalido; citare una suite non significa averla eseguita (`pass`, `fail`, `non eseguito`).
- **Second Brain**: QMD/Graphify e `.harness/memory/{facts,lessons}.md` sono puntatori a evidenza datata, non copie degli ADR.

## 2026-12-29 — slug CMS gia' localizzati in sitemap

`BuildSitemapAction` normalizza i path CMS che iniziano con una locale supportata (`it/privacy` da slug `it.privacy`): rimuove il prefisso dal path e usa quella locale come unica canonica, unendo le pagine sorelle per locale sullo stesso path. Evita URL a doppia locale (`/it/it/...`, `/it/en/...`) e pubblica le canoniche (`/it/privacy`, `/en/privacy`). - Rat-Man
