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
 *  ViewServiceProvider.php
 * 
 * @author Galih Sterisma (https://github.com/sterisma)
 * @since 1.0.0
*/

declare(strict_types=1);

namespace Sterisma\Flashlite\Provider\ServiceProviders;

use Override;
use Sterisma\Flashlite\Config\ConfigRepository;
use Sterisma\Flashlite\View\ViewRenderer;
use Sterisma\Flashlite\Provider\ServiceProvider;

/**
 * Service provider yang khusus menangani Response yang berupa halaman web (HTML).
*/
class ViewServiceProvider extends ServiceProvider {
    #[Override]
    public function register(): void
    {
        $this->container->set(
            ViewRenderer::class,
            function() {
                /**
                 * @var ConfigRepository $config
                */
                $config = $this->container->get(ConfigRepository::class);

                return new ViewRenderer(
                    $config->get('view.path')
                );
            }
        );
    }
}