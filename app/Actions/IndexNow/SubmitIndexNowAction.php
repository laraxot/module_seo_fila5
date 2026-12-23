<?php

declare(strict_types=1);

namespace Modules\Seo\Actions\IndexNow;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Spatie\QueueableAction\QueueableAction;

use function Safe\parse_url;
use function Safe\preg_match;

/**
 * Avvisa i motori IndexNow che questi URL sono nuovi o cambiati (protocollo: https://www.indexnow.org/documentation).
 *
 * Generica: chi pubblica qualcosa (un mercato, un articolo) chiama `onQueue()->execute($urls)`. Solo URL del sito,
 * massimo 10.000 per richiesta; senza chiave configurata (`seo.config.indexnow.key`, env INDEXNOW_KEY) non fa nulla.
 */
final class SubmitIndexNowAction
{
    use QueueableAction;

    public const int MAX_URLS = 10000;

    /**
     * @param  list<string>  $urls
     * @return int URL inviati (0 se disattivato o niente da inviare)
     */
    public function execute(array $urls): int
    {
        $key = self::key();
        if ($key === null) {
            return 0;
        }

        $host = parse_url(url('/'), PHP_URL_HOST);
        if (! is_string($host) || $host === '' || in_array($host, ['localhost', '127.0.0.1'], true)) {
            return 0;
        }

        // solo URL di questo host: il protocollo rifiuta l'intera richiesta se un URL e' di un altro dominio
        $list = array_values(array_unique(array_filter(
            $urls,
            static fn (string $url): bool => parse_url($url, PHP_URL_HOST) === $host,
        )));
        if ($list === []) {
            return 0;
        }

        // stesso schema degli URL inviati: con APP_URL in http dietro un proxy https il file chiave risultava su http
        $scheme = parse_url($list[0], PHP_URL_SCHEME);
        $keyLocation = (is_string($scheme) ? $scheme : 'https').'://'.$host.'/indexnow.txt';
        $endpoint = config('seo.config.indexnow.endpoint');
        $sent = 0;
        foreach (array_chunk($list, self::MAX_URLS) as $chunk) {
            try {
                $response = Http::timeout(15)->asJson()->post(is_string($endpoint) ? $endpoint : 'https://api.indexnow.org/indexnow', [
                    'host' => $host,
                    'key' => $key,
                    'keyLocation' => $keyLocation,
                    'urlList' => $chunk,
                ]);
            } catch (ConnectionException $e) {
                Log::warning('IndexNow non raggiungibile', ['error' => $e->getMessage()]);

                continue;
            }
            // 200 e 202 = ricevuto; 403 chiave non valida, 422 URL non dell'host, 429 troppe richieste
            if (in_array($response->status(), [200, 202], true)) {
                $sent += count($chunk);
            } else {
                Log::warning('IndexNow ha rifiutato la richiesta', ['status' => $response->status(), 'body' => mb_substr($response->body(), 0, 300)]);
            }
        }

        return $sent;
    }

    /** Chiave valida per il protocollo (8-128 caratteri a-z A-Z 0-9 -), oppure null. */
    public static function key(): ?string
    {
        $key = config('seo.config.indexnow.key');

        return is_string($key) && preg_match('/^[a-zA-Z0-9-]{8,128}$/', $key) === 1 ? $key : null;
    }

    /** Risposta di /indexnow.txt: il file che dimostra che la chiave e' di questo sito. */
    public function __invoke(): Response
    {
        $key = self::key();
        abort_if($key === null, 404);

        return response($key, 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }
}
