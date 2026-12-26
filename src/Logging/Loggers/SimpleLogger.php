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
 *  SimpleLogger.php
 * 
 * @author Galih Sterisma (https://github.com/sterisma)
 * @since 1.0.0
*/


declare(strict_types=1);

namespace Sterisma\Flashlite\Logging\Loggers;

use Sterisma\Flashlite\Logging\LoggerInterface;
use Sterisma\Flashlite\Logging\LogLevel;

final class SimpleLogger implements LoggerInterface
{
    public function __construct(
        private readonly string $logPath
    ) {}

    public function debug(string $message, array $context = []): void
    {
        $this->log(
            LogLevel::DEBUG,
            $message,
            $context
        );
    }

    public function info(string $message, array $context = []): void
    {
        $this->log(
            LogLevel::INFO,
            $message,
            $context
        );
    }

    public function warning(string $message, array $context = []): void
    {
        $this->log(
            LogLevel::WARNING,
            $message,
            $context
        );
    }

    public function error(string $message, array $context = []): void
    {
        $this->log(
            LogLevel::ERROR,
            $message,
            $context
        );
    }

    public function log(string $level, string $message, array $context = []): void
    {
        $directory = dirname($this->logPath);

        if (!is_dir($directory)) {
            mkdir(
                $directory,
                0777,
                true
            );
        }

        $entry = sprintf(
            "[%s] [%s] %s %s%s",
            date('Y-m-d H:i:s'),
            $level,
            $message,
            json_encode($context),
            PHP_EOL
        );

        file_put_contents(
            $this->logPath,
            $entry,
            FILE_APPEND
        );
    }
}
