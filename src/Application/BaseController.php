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
 *  BaseController.php
 * 
 * @author Galih Sterisma (https://github.com/sterisma)
 * @since 1.0.0
 */

declare(strict_types=1);

namespace Sterisma\Flashlite\Application;

use Sterisma\Flashlite\Http\Responses\HtmlResponse;
use Sterisma\Flashlite\Http\Responses\JsonResponse;
use Sterisma\Flashlite\View\ViewFactory;

/**
 * Kelas dasar untuk membuat Controller.
 */
class BaseController
{
    public function __construct(
        private readonly ViewFactory $view
    ) {}

    /**
     * Mengembalikan berupa JsonResponse.
     */
    public function json(int $status_code = 200, string $message = "OK", mixed $data = null): JsonResponse
    {
        return new JsonResponse(
            [
                'status_code' => $status_code,
                'message' => $message,
                'data' => $data,
            ],
            $status_code
        );
    }

    /**
     * Menampilkan halaman web html.
     * 
     * @param string $view_path file html. cara tulisnya: "folder/filehtml"
     * @param array $data data yang ingin dimunculkan pada html.
     */
    public function render(string $view_path, array $data = []): HtmlResponse
    {
        return $this->view->make($view_path, $data);
    }

    /**
     * Menampilkan halaman web dengan bantuan View Engine.
    */
    public function view(): ViewFactory
    {
        return $this->view;
    }
}
