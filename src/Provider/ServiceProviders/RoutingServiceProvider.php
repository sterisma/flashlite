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
 *  RoutingServiceProvider.php
 * 
 * @author Galih Sterisma (https://github.com/sterisma)
 * @since 1.0.0
*/

declare(strict_types=1);

namespace Sterisma\Flashlite\Provider\ServiceProviders;

use Override;
use Sterisma\Flashlite\Routing\RouteCollector;
use Sterisma\Flashlite\Routing\Router;
use Sterisma\Flashlite\Provider\ServiceProvider;

/**
 * Service provider yang khusus menangani Penjaluran Endpoint (Routing).
*/
class RoutingServiceProvider extends ServiceProvider
{
    #[Override]
    public function register(): void
    {
        $this->container->set(Router::class, Router::class);

        $this->container->set(
            RouteCollector::class,
            fn () => new RouteCollector(
                $this->container->get(Router::class)
            )
        );
    }
}
