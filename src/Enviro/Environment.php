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
 *  Environment.php
 * 
 * @author Galih Sterisma (https://github.com/sterisma)
 * @since 1.0.0
 */

declare(strict_types=1);

namespace Sterisma\Flashlite\Enviro;

/**
 * Kelas yang merepresentasikan config yang berasal dari file .env 
 */
final class Environment
{
    public function __construct(private array $variables = []) {}

    /**
     * Menambahkan variable ke environment.
     */
    public function set(string $key, mixed $value): void
    {
        $this->variables[$key] = $value;
    }

    /**
     * Mengembalikan config yang cocok dengan $key.
     * 
     * Jika tidak ditemukan maka $default yang akan dikembalikan.
     */
    public function get(string $key, mixed $default = null): mixed
    {
        return $this->variables[$key] ?? $default;
    }

    /**
     * Mengecek apakah ada config yang cocok dengan $key.
     */
    public function has(string $key): bool
    {
        return array_key_exists($key, $this->variables);
    }

    /**
     * Mengembalikan semua config(s).
     */
    public function all(): array
    {
        return $this->variables;
    }
}
