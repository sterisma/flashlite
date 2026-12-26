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
 *  EnvLoader.php
 * 
 * @author Galih Sterisma (https://github.com/sterisma)
 * @since 1.0.0
 */

declare(strict_types=1);

namespace Sterisma\Flashlite\Enviro;

use Sterisma\Flashlite\Enviro\Environment;
use Sterisma\Flashlite\Exception\NonHttpExceptions\EnvFileNotFoundException;

/**
 * Kelas Pemanggil environment config(s)
 */
final class EnvLoader
{
    /**
     * Memanggil environment config(s) yang terdapat di dalam file .env
     */
    public function load(string $path): Environment
    {
        $enviro = new Environment();

        if (!file_exists($path))
            throw new EnvFileNotFoundException();

        $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

        foreach ($lines as $line) {
            $line = trim($line);

            if ($line === '' || str_starts_with($line, '#')) continue;

            [$key, $value] = explode('=', $line, 2);

            $key  = trim($key);
            $value = trim($value);

            $value = (is_string($value)) ?
                $this->castStringValue($value) :
                $value;

            $enviro->set($key, $value);

            $_ENV[$key] = $value;

            $_SERVER[$key] = $value;

            putenv("{$key}={$value}");
        }

        return $enviro;
    }

    private function castStringValue(string $value): mixed
    {
        return match (strtolower($value)) {
            'true' => true,
            'false' => false,
            'null' => null,
            default => $value
        };
    }
}
