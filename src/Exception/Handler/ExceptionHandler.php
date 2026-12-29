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
 *  ExceptionHandler.php
 * 
 * @author Galih Sterisma (https://github.com/sterisma)
 * @since 1.0.0
 */

declare(strict_types=1);

namespace Sterisma\Flashlite\Exception\Handler;

use Override;
use Psr\Http\Message\ResponseInterface;
use Sterisma\Flashlite\Config\ConfigRepository;
use Sterisma\Flashlite\Exception\Handler\ExceptionHandlerInterface;
use Sterisma\Flashlite\Exception\HttpExceptions\HttpException;
use Sterisma\Flashlite\Logging\LoggerInterface;
use Throwable;

final class ExceptionHandler implements ExceptionHandlerInterface
{

    public function __construct(
        private readonly ConfigRepository $config,
        private LoggerInterface $logger
    ) {}

    #[Override]
    public function handle(Throwable $exception, ResponseInterface $response): ResponseInterface
    {
        $debug = (bool) $this->config->get('app.debug', false);
        $logEnabled = (bool) $this->config->get('log.enable', false);

        $payload = $debug ?
            [
                'message' => $exception->getMessage(),
                'file' => $exception->getFile(),
                'line' => $exception->getLine(),
                'trace' => $exception->getTrace(),
            ] :
            [
                'message' => $exception->getMessage(),
            ];

        $json = json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE | JSON_PRETTY_PRINT);
        if ($json === false) {
            $json = '{"error":"Internal Server Error","message":"Failed to encode exception payload"}';
        }

        $response
            ->getBody()
            ->write($json);

        $statusCode = ($exception instanceof HttpException) ?
            $exception->getStatusCode() :
            500;

        if ($logEnabled) {
            $this->logger->error(
                $exception->getMessage(),
                [
                    'file' => $exception->getFile(),
                    'line' => $exception->getLine(),
                ]
            );
        }

        return $response
            ->withStatus($statusCode)
            ->withHeader(
                'Content-Type',
                'application/json'
            );
    }
}
