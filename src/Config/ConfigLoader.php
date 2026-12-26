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
 *  ConfigLoader.php
 * 
 * @author Galih Sterisma (https://github.com/sterisma)
 * @since 1.0.0
*/

declare(strict_types=1);

namespace Sterisma\Flashlite\Config;

use Sterisma\Flashlite\Enviro\Environment;
use Sterisma\Flashlite\Enviro\EnvValue;

/**
 * Class Pemanggil config
*/
final class ConfigLoader
{
    public function __construct(
        private readonly Environment $environment
    ) {}

    /**
     * Memanggil semua config yang ada di dalam sebuah directory (folder).
    */
    public function load(string $directory, ConfigRepository $repository): void
    {
        foreach (glob($directory . '/*.php') as $file) {
            $name = pathinfo($file, PATHINFO_FILENAME);

            $config = require $file;

            $repository->set($name, $this->resolve($config));
        }
    }

    /**
     * Memetakan config.
    */
    private function resolve(mixed $config): mixed
    {
        return match (true) {
            $config instanceof EnvValue => $this->environment->get(
                $config->key,
                $config->default
            ),

            is_array($config) => array_map(
                fn($item) => $this->resolve($item),
                $config
            ),

            default => $config,
        };
    }
}
