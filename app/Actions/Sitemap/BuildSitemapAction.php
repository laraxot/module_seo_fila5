<?php

declare(strict_types=1);

namespace Modules\Seo\Actions\Sitemap;

use DateTimeInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Response;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
use Modules\Cms\Actions\Head\GetRobotsPolicyAction;
use Modules\Cms\Actions\Head\GetWrittenLocalesAction;
use Modules\Cms\Models\Page;
use Modules\Seo\Contracts\SitemapLastModifiedContract;
use Modules\Seo\Contracts\SitemapLocalizedPathsContract;
use Modules\Seo\Contracts\SitemapPathsContract;
use Modules\Seo\Datas\SeoConfigData;
use Modules\Xot\Actions\Cast\SafeStringCastAction;
use Spatie\QueueableAction\QueueableAction;

use function Safe\preg_replace;
use function Safe\strtotime;

/**
 * sitemap.xml delle pagine pubbliche in tutte le lingue (Linee guida di design 4.3.9, DCP-166).
 *
 * Le pagine vengono dal CMS (JSON del tenant). Restano fuori: le pagine di prova (`tests.`), quelle dietro `auth`
 * (non indicizzabili) e quelle che hanno senso solo con un parametro (`tickets.confirmation` usa `?code`, un dato personale;
 * `segnalazione-dettaglio` e' uno schema). `lastmod` solo dove c'e' una data vera: per una pagina CMS l'`updated_at`
 * scritto nel suo JSON (mai la data del file, che cambia a ogni checkout: DCP-167), per le pagine dei moduli la data di
 * `SitemapLastModifiedContract` (es. mercati, articoli, eventi). Senza data, niente `<lastmod>`.
 *
 * @see Modules/Seo/docs/adr/0003-sitemap-built-in-seo-fed-by-tagged-sources.md
 *
 * Le pagine di dettaglio (un articolo, un evento, una segnalazione) non sono pagine del CMS: le elencano i moduli che le possiedono
 * tramite `SitemapPathsContract` (DCP-273), registrati sotto il tag `SitemapPathsContract::TAG`. Seo non conosce i loro modelli.
 */
final class BuildSitemapAction
{
    use QueueableAction;

    /** Risposta HTTP della rotta `/sitemap.xml` (invokable: `route:cache` non ammette closure). */
    public function __invoke(): Response
    {
        return response($this->execute(), 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }

    public function execute(): string
    {
        $locales = array_keys(LaravelLocalization::getSupportedLocales());
        $default = LaravelLocalization::getDefaultLocale();
        $default = is_string($default) ? $default : 'it';

        $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n"
            .'<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">'."\n";

        // Stessa regola del <head> (Cms `GetRobotsPolicyAction`): una URL `noindex` non va in sitemap e gli hreflang
        // collegano solo le lingue in cui la pagina esiste davvero.
        $policy = app(GetRobotsPolicyAction::class);
        foreach ($this->indexableEntries() as $entry) {
            $pageLocales = array_values(array_filter(
                $locales,
                static fn (string $locale): bool => ($entry['written'] === null || in_array($locale, $entry['written'], true))
                    && $policy->isIndexable('/'.$locale.'/'.($entry['paths'][$locale] ?? $entry['path']), $locales),
            ));
            foreach ($pageLocales as $locale) {
                $xml .= "  <url>\n    <loc>".$this->url($locale, $entry['paths'][$locale] ?? $entry['path'])."</loc>\n";
                if ($entry['lastmod'] !== null) {
                    $xml .= '    <lastmod>'.htmlspecialchars($entry['lastmod'], ENT_XML1 | ENT_QUOTES, 'UTF-8')."</lastmod>\n";
                }
                if (count($pageLocales) > 1) {
                    foreach ($pageLocales as $alternate) {
                        $xml .= '    <xhtml:link rel="alternate" hreflang="'.$alternate.'" href="'.$this->url($alternate, $entry['paths'][$alternate] ?? $entry['path'])."\"/>\n";
                    }
                    if (in_array($default, $pageLocales, true)) {
                        $xml .= '    <xhtml:link rel="alternate" hreflang="x-default" href="'.$this->url($default, $entry['paths'][$default] ?? $entry['path'])."\"/>\n";
                    }
                }
                $xml .= "  </url>\n";
            }
        }

        return $xml.'</urlset>'."\n";
    }

    /**
     * `path`: percorso senza lingua ('' per la home, 'privacy', 'tickets/track', 'blog/{slug}', 'tickets/{id}').
     * `written`: lingue in cui la pagina CMS e' scritta (titolo e contenuto); `null` = nessuna restrizione (URL di dettaglio dei moduli).
     *
     * `lastmod`: data dell'ultima modifica, solo se la fonte la conosce.
     *
     * @return list<array{path: string, paths: array<string, string>, written: list<string>|null, lastmod: string|null}>
     */
    private function indexableEntries(): array
    {
        // La chiave comincia con '/': un percorso numerico ('2024') non diventi un indice intero di PHP.
        $entries = [];
        $aliases = SeoConfigData::make()->pathAliases();
        foreach ($this->indexableCmsPages() as $page) {
            $slug = app(SafeStringCastAction::class)->execute($page->getAttribute('slug'));
            // Stessa regola del <head> (pagine di prova, `auth.*`, modello di dettaglio `*.view`, alias che reindirizzano, pagine dietro `auth`).
            if (! app(GetRobotsPolicyAction::class)->isPageIndexable($slug, $page->getAttribute('middleware'))) {
                continue;
            }
            $path = $this->pathOf($slug);
            [$path, $written] = $this->normalizeLocalizedPath($path, app(GetWrittenLocalesAction::class)->execute($page));
            // Un alias risponde 301 alla pagina canonica (`SeoConfigData::pathAliases()`): in sitemap va solo l'URL finale.
            if (array_key_exists($path, $aliases)) {
                continue;
            }
            $key = '/'.$path;
            // Pagine sorelle per locale (`it.privacy`, `en.privacy`) condividono il path: unisci le locali.
            $written = array_values(array_unique(array_merge($entries[$key]['written'] ?? [], $written)));
            $paths = array_merge($entries[$key]['paths'] ?? [], array_fill_keys($written, $path));
            $entries[$key] = [
                'path' => $path,
                'paths' => $paths,
                'written' => $written,
                'lastmod' => $this->lastModified($page),
            ];
        }

        foreach (app()->tagged(SitemapPathsContract::TAG) as $source) {
            if ($source instanceof SitemapPathsContract) {
                // lingue per percorso, se la fonte le conosce (mercato tradotto solo in alcune lingue)
                $written = $source instanceof SitemapLocalizedPathsContract ? $source->writtenLocales() : [];
                $modified = $source instanceof SitemapLastModifiedContract ? $source->lastModified() : [];
                foreach ($source->execute() as $path) {
                    if (! str_starts_with(trim($path, '/'), 'tests/') && trim($path, '/') !== 'tests') {
                        // Una pagina CMS gia' vista conserva le sue lingue: il modulo che la elenca non ne sa nulla.
                        $entries['/'.$path] ??= ['path' => $path, 'written' => $written[$path] ?? null, 'paths' => [], 'lastmod' => $modified[$path] ?? null];
                    }
                }
            }
        }

        ksort($entries, SORT_STRING);

        return array_values($this->mergeLocalizedPathGroups($entries));
    }

    /**
     * Fonde le pagine sorelle con slug tradotto (`localizedPathGroups()`, es.
     * `servizi`/`services` e i loro figli) in una sola entry con il percorso di
     * ogni lingua: cosi' il rendering emette `hreflang` reciproci e `x-default`.
     * Senza fusione ogni slug resta monolingua e gli alternate mancano.
     *
     * @param  array<string, array{path: string, paths: array<string, string>, written: list<string>|null, lastmod: string|null}>  $entries
     * @return array<string, array{path: string, paths: array<string, string>, written: list<string>|null, lastmod: string|null}>
     */
    private function mergeLocalizedPathGroups(array $entries): array
    {
        foreach (SeoConfigData::make()->localizedPathGroups() as $group) {
            $bySuffix = [];
            foreach ($entries as $key => $entry) {
                if ($entry['written'] === null) {
                    continue;
                }
                foreach ($group as $locale => $base) {
                    if (! in_array($locale, $entry['written'], true)) {
                        continue;
                    }
                    if ($entry['path'] === $base || str_starts_with($entry['path'], $base.'/')) {
                        $bySuffix[substr($entry['path'], strlen($base))][$locale] = $key;
                    }
                }
            }
            foreach ($bySuffix as $suffix => $localeKeys) {
                if (count($localeKeys) < 2) {
                    $key = array_values($localeKeys)[0];
                    foreach ($group as $locale => $base) {
                        if (in_array($locale, $entries[$key]['written'] ?? [], true)) {
                            $entries[$key]['paths'][$locale] = $base.$suffix;
                        }
                    }

                    continue;
                }
                $keep = null;
                foreach ($localeKeys as $locale => $key) {
                    if ($keep === null) {
                        $keep = $key;

                        continue;
                    }
                    $entries[$keep]['written'] = array_values(array_unique(array_merge($entries[$keep]['written'] ?? [], $entries[$key]['written'] ?? [])));
                    $entries[$keep]['paths'][$locale] = $entries[$key]['path'];
                    $lastmod = $entries[$key]['lastmod'];
                    if ($lastmod !== null && ($entries[$keep]['lastmod'] === null || $lastmod > $entries[$keep]['lastmod'])) {
                        $entries[$keep]['lastmod'] = $lastmod;
                    }
                    unset($entries[$key]);
                }
            }
        }

        return $entries;
    }

    /**
     * @return Collection<int, Page>
     */
    private function indexableCmsPages(): Collection
    {
        /** @var Builder<Page> $query */
        $query = Page::query();

        return $query->get();
    }

    /**
     * Data W3C (`AAAA-MM-GG`) dell'ultima modifica scritta nel JSON della pagina (`updated_at`), o null se non c'e'.
     *
     * @see Modules/Seo/docs/adr/0003-sitemap-built-in-seo-fed-by-tagged-sources.md
     */
    private function lastModified(Page $page): ?string
    {
        $updatedAt = $page->getAttribute('updated_at');
        if ($updatedAt instanceof DateTimeInterface) {
            return $updatedAt->format('Y-m-d');
        }

        if (\is_string($updatedAt) && $updatedAt !== '') {
            try {
                return date('Y-m-d', strtotime($updatedAt));
            } catch (\Throwable) {
                return null;
            }
        }

        return null;
    }

    private function pathOf(string $slug): string
    {
        $slug = SafeStringCastAction::cast(preg_replace('/\.index$/', '', $slug));

        return $slug === 'home' ? '' : str_replace('.', '/', $slug);
    }

    private function url(string $locale, string $path): string
    {
        return htmlspecialchars(url('/'.$locale.($path === '' ? '' : '/'.$path)), ENT_XML1 | ENT_QUOTES, 'UTF-8');
    }

    /**
     * Gli slug CMS possono gia' includere la locale (`it.privacy` -> `it/privacy`):
     * in quel caso la locale dello slug e' l'unica canonica, senza prefissarla
     * di nuovo (`/it/it/privacy`, `/it/en/privacy`) ne' incrociarla con le altre.
     *
     * @param  list<string>  $written
     * @return array{string, list<string>}
     */
    private function normalizeLocalizedPath(string $path, array $written): array
    {
        $locales = array_keys(LaravelLocalization::getSupportedLocales());
        $segments = explode('/', trim($path, '/'));
        $first = $segments[0];

        if ($first === '' || ! in_array($first, $locales, true)) {
            return [$path, $written];
        }

        array_shift($segments);

        return [implode('/', $segments), [$first]];
    }
}
