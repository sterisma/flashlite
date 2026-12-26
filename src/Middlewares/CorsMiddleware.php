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
 *  CorsMiddleware.php
 * 
 * @author Galih Sterisma (https://github.com/sterisma)
 * @since 1.0.0
*/


declare(strict_types=1);

namespace Sterisma\Flashlite\Middlewares;

use Nyholm\Psr7\Response;
use Psr\Http\Message\ServerRequestInterface;
use Sterisma\Flashlite\Http\RequestHandlerInterface;
use Psr\Http\Message\ResponseInterface;
use Override;

/**
 * Kelas middleware untuk menangani CORS.
*/
final class CorsMiddleware implements MiddlewareInterface
{
    #[Override]
    public function process(ServerRequestInterface $request, RequestHandlerInterface $handler): ResponseInterface
    {
        if (strtoupper($request->getMethod()) === 'OPTIONS') {
            return (new Response())
                ->withHeader(
                    'Access-Control-Allow-Origin',
                    '*'
                )
                ->withHeader(
                    'Access-Control-Allow-Methods',
                    'GET, POST, PUT, PATCH, DELETE, OPTIONS'
                )
                ->withHeader(
                    'Access-Control-Allow-Headers',
                    'Content-Type, Authorization'
                );
        }

        $response = $handler->handle($request);

        return $response
            ->withHeader(
                'Access-Control-Allow-Origin',
                '*'
            )
            ->withHeader(
                'Access-Control-Allow-Methods',
                'GET, POST, PUT, PATCH, DELETE, OPTIONS'
            )
            ->withHeader(
                'Access-Control-Allow-Headers',
                'Content-Type, Authorization'
            );
    }
}
