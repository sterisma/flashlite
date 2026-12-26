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
 *  ViewRenderer.php
 * 
 * @author Galih Sterisma (https://github.com/sterisma)
 * @since 1.0.0
*/

declare(strict_types=1);

namespace Sterisma\Flashlite\View;

use Sterisma\Flashlite\Exception\HttpExceptions\FileNotFoundException;



/**
 * Kelas Penampil HTML
*/
final class ViewRenderer
{
    public function __construct(
        private readonly string $viewPath
    ) {}

    /**
     * Menampilkan file html ($view).
    */
    public function render(string $view, array $data = []): string
    {
        $file = sprintf(
            '%s/%s.php',
            rtrim($this->viewPath, '/'),
            $view
        );

        if (!file_exists($file)) {
            throw new FileNotFoundException(
                sprintf(
                    'View [%s] not found.',
                    $view
                )
            );
        }

        extract($data, EXTR_SKIP);

        ob_start();

        require $file;

        return ob_get_clean();
    }
}
