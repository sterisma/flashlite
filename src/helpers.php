<?php

/**
 * Perhatian:
 *  File ini merupakan bagian dari kode sumber perangkat lunak Flashlite.
 *  Anda diijinkan untuk memodifikasi sebagian atau keseluruhan kode, dan atau
 *  mendistribusikan, dan atau menyalin, dan atau mengambil keuntungan komersil 
 *  dari kode sumber ini secara parsial maupun keselurahan. 
 *  Dengan ketentuan wajib bagi Anda untuk selalu menyertakan klausa ini 
 *  (tanpa merubah kalimat ataupun isi) pada setiap kode sumber Anda.
 *  Dan juga wajib bagi Anda untuk selalu menyertakan file lisensi (MIT License)
 *  yang ada pada folder projek.
 *  Jika Anda tidak mengikuti klausa ini, maka Anda dianggap dengan sengaja 
 *  maupun tidak sengaja telah melanggar kode etik dan HAKI yang berlaku.
 * 
 *  helpers.php
 * 
 * @author Galih Sterisma (https://github.com/sterisma)
 * @since 1.0.0
 */

declare(strict_types=1);

use Sterisma\Flashlite\Enviro\EnvValue;
use Sterisma\Flashlite\Http\Responses\HtmlResponse;
use Sterisma\Flashlite\Http\Responses\JsonResponse;
use Sterisma\Flashlite\View\ViewRenderer;

/**
 * Fungsi untuk menampilkan html.
 */
if (!function_exists('view')) {
    function view(string $view, array $data = []): HtmlResponse
    {
        global $container;

        /**
         * @var ViewRenderer $renderer
         */
        $renderer = $container->get(ViewRenderer::class);

        return new HtmlResponse(
            $renderer->render($view, $data)
        );
    }
}

/**
 * Fungsi yang mengembalikan HtmlResponse apapun inputnya.
 */
if (!function_exists('html')) {
    function html(string $content, int $statusCode = 200): HtmlResponse
    {
        return new HtmlResponse($content, $statusCode);
    }
}

/**
 * Fungsi yang mengembalikan JsonResponse apapun inputnya.
 */
if (!function_exists('json')) {
    function json(mixed $content, int $statusCode = 200): JsonResponse
    {
        return new JsonResponse($content, $statusCode);
    }
}

/**
 * Fungsi untuk mengambil environment config.
 */
if (!function_exists('env')) {
    function env(string $key, mixed $default = null): EnvValue
    {
        return new EnvValue($key, $default);
    }
}


if (! function_exists('asset')) {
    /**
     * Generate asset URL.
     */
    function asset(string $path): string
    {
        $baseUrl = rtrim(
            str_replace(
                '\\',
                '/',
                dirname($_SERVER['SCRIPT_NAME'])
            ),
            '/'
        );

        if ($baseUrl !== '' && str_starts_with($path, $baseUrl)) {
            $path = substr($path, strlen($baseUrl));
        }

        $path = '/' . trim($path, '/');

        return $path === '//' ? '/'  : $path;
    }
}
