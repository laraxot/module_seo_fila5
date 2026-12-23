<?php

declare(strict_types=1);

namespace Modules\Seo\Contracts;

/**
 * Fonte della sitemap che sa quando ogni pagina e' cambiata davvero (es. un mercato o un articolo: `updated_at`).
 *
 * Google usa `<lastmod>` solo se e' "costantemente e verificabilmente accurato": una data inventata o uguale per
 * tutte le pagine viene ignorata. Per questo le pagine CMS (senza una data affidabile, DCP-167) non lo hanno.
 */
interface SitemapLastModifiedContract extends SitemapPathsContract
{
    /**
     * @return array<string, string> percorso (come in execute()) => data ISO 8601 (W3C Datetime) dell'ultima modifica
     */
    public function lastModified(): array;
}
