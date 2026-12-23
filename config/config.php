<?php

declare(strict_types=1);

return [
    'name' => 'Seo',
    // 'icon' => 'heroicon-o-x-mark',
    'icon' => 'fas-superscript',
    'navigation_sort' => 1,

    /*
     * IndexNow (Bing, Yandex, Seznam, Naver...): avvisa i motori quando una pagina nasce o cambia, invece di
     * aspettare il prossimo giro del crawler. Senza chiave non si invia nulla. La chiave e' pubblica per
     * costruzione: si legge in /indexnow.txt. Google non usa IndexNow (per Google resta la sitemap).
     */
    /*
     * Canali ufficiali del sito. Telegram: il bot di Notify (TELEGRAM_BOT_TOKEN) deve essere amministratore del canale.
     * `channels`: per quali canali l'AI prepara una bozza quando esce un contenuto (report, articolo).
     */
    'social' => [
        'telegram_chat_id' => env('SEO_TELEGRAM_CHAT_ID'),
        'channels' => array_values(array_filter(explode(',', (string) env('SEO_SOCIAL_CHANNELS', 'telegram,x,linkedin')))),
    ],

    'indexnow' => [
        'key' => env('INDEXNOW_KEY'),
        'endpoint' => env('INDEXNOW_ENDPOINT', 'https://api.indexnow.org/indexnow'),
    ],

    /*
     * Gli alias delle pagine doppie (`path_aliases`) non stanno piu' qui: sono un'impostazione del tenant, con i valori
     * di default in `Modules\Seo\Datas\SeoConfigData` (`config/{tenant}/seo.php`, modificabile dalla SettingPage).
     */
];
