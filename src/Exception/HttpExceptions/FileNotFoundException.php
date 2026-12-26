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
 *  FileNotFoundException.php
 * 
 * @author Galih Sterisma (https://github.com/sterisma)
 * @since 1.0.0
 */


declare(strict_types=1);

namespace Sterisma\Flashlite\Exception\HttpExceptions;

use Sterisma\Flashlite\Exception\HttpExceptions\HttpException;

/**
 * Error 500 File Not Found.
 * 
 * FileNotFound terjadi saat aplikasi gagal menemukan file yang dicari atau file tidak ada.
 */
final class FileNotFoundException extends HttpException
{
    public function __construct(string $message = "File Not Found")
    {
        return parent::__construct($message, 500);
    }
}
