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
 *  MiddlewarePipeline.php
 * 
 * @author Galih Sterisma (https://github.com/sterisma)
 * @since 1.0.0
*/


declare(strict_types=1);

namespace Sterisma\Flashlite\Middlewares;

use Override;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Message\ResponseInterface;
use Sterisma\Flashlite\Http\RequestHandlerInterface;

/**
 * Kelas konkrit yang menangani Middleware.
*/
final class MiddlewarePipeline implements RequestHandlerInterface
{
    public function __construct(
        private array $middlewares,
        private RequestHandlerInterface $handler,
        private int $index = 0
    ) {}

    #[Override]
    public function handle(ServerRequestInterface $request): ResponseInterface
    {
        if (!isset($this->middlewares[$this->index])) {
            return $this->handler->handle($request);
        }

        return $this->middlewares[$this->index]->process(
            $request,
            new self(
                $this->middlewares,
                $this->handler,
                $this->index + 1
            )
        );
    }
}
