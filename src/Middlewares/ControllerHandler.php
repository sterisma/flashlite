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
 *  ControllerHandler.php
 * 
 * @author Galih Sterisma (https://github.com/sterisma)
 * @since 1.0.0
*/


declare(strict_types=1);

namespace Sterisma\Flashlite\Middlewares;

use Override;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Sterisma\Flashlite\Http\RequestHandlerInterface;
use Sterisma\Flashlite\Routing\Dispatcher;
use Sterisma\Flashlite\Routing\RouteMatch;

/**
 * Kelas Kontrit yang menangani Request.
*/
final class ControllerHandler implements RequestHandlerInterface
{
    public function __construct(
        private Dispatcher $dispatcher,
        private RouteMatch $match,
        private ResponseInterface $response
    ) {}

    #[Override]
    public function handle(ServerRequestInterface $request): ResponseInterface
    {
        return $this->dispatcher->dispatch(
            $this->match,
            $request,
            $this->response
        );
    }
}
