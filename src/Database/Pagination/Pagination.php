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
 *  Pagination.php
 * 
 * @author Galih Sterisma (https://github.com/sterisma)
 * @since 1.0.0
*/

declare(strict_types=1);

namespace Sterisma\Flashlite\Database\Pagination;


final readonly class Pagination
{
    public function __construct(
        public array $items,
        public int $page,
        public int $perPage,
        public int $total
    ) {}

    /**
     * Mengembalikan jumlah total pages.
     */
    public function totalPages(): int
    {
        return (int) ceil(
            $this->total / $this->perPage
        );
    }

    /**
     * Mengembalikan true jika next page ada.
    */
    public function hasNextPage(): bool
    {
        return $this->page < $this->totalPages();
    }

    /**
     * Mengembalikan true jika previous page ada.
    */
    public function hasPreviousPage(): bool
    {
        return $this->page > 1;
    }
}
