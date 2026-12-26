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
 *  ConfigRepository.php
 * 
 * @author Galih Sterisma (https://github.com/sterisma)
 * @since 1.0.0
*/

declare(strict_types=1);

namespace Sterisma\Flashlite\Config;

/**
 * Class Penampung config
*/
final class ConfigRepository
{
    private array $items = [];

    /**
     * Menambahkan config ke dalam repositori config.
    */
    public function set(string $key, mixed $value): void
    {
        // check dot exists
        if (str_contains($key, '.')) {
            $segments = explode('.', $key);

            $items = &$this->items;

            foreach ($segments as $segment) {
                if (!isset($items[$segment]) || !is_array($items[$segment])) {
                    $items[$segment] = [];
                }

                $items = &$items[$segment];
            }

            $items = $value;
        } else {
            $this->items[$key] = $value;
        }
    }

    /**
     * Mengembalikan semua config(s).
    */
    public function all(): array
    {
        return $this->items;
    }

    /**
     * Mengembalikan config yang dicari sesuai $key.
     * 
     * Jika tidak ditemukan, nilai $default yang akan dikembalikan.
    */
    public function get(string $key, mixed $default = null): mixed
    {
        $segments = explode('.', $key);

        $value = $this->items;

        foreach ($segments as $segment) {
            if (!isset($value[$segment])) return $default;

            $value = $value[$segment];
        }

        return $value;
    }

    /**
     * Mengecek apakah config dengan $key ada di dalam repositori config.
    */
    public function has(string $key): bool
    {
        return $this->get($key, '__missing__') !== '__missing__';
    }
}
