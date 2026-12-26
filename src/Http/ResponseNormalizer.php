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
 *  ResponseNormalizer.php
 * 
 * @author Galih Sterisma (https://github.com/sterisma)
 * @since 1.0.0
*/


declare(strict_types=1);

namespace Sterisma\Flashlite\Http;

use JsonSerializable;
use RuntimeException;
use Psr\Http\Message\ResponseInterface;
use Sterisma\Flashlite\Http\Responses\HtmlResponse;
use Sterisma\Flashlite\Http\Responses\JsonResponse;

/**
 * Kelas yang selalu mengembalikan hasil berupa ResponseInterface.
*/
final class ResponseNormalizer
{
    /**
     * Mengembalikan ResponseInterface apapun inputnya.
    */
    public function normalize(mixed $result, ResponseInterface $response): ResponseInterface
    {
        return match (true) {
            $result instanceof ResponseInterface => $result,

            $result instanceof HtmlResponse => $this->htmlResponse(
                $result,
                $response
            ),

            $result instanceof JsonSerializable => $this->jsonResponse(
                $result,
                $response
            ),

            $result instanceof JsonResponse => $this->jsonResponse(
                $result,
                $response
            ),

            is_array($result) => $this->jsonResponse(
                $result,
                $response
            ),

            is_object($result) => $this->jsonResponse(
                $result,
                $response
            ),

            is_string($result) => $this->textResponse(
                $result,
                $response
            ),

            $result === null => $response->withStatus(204),

            default => throw new RuntimeException(
                sprintf(
                    'Unsupported response type [%s]',
                    get_debug_type($result)
                )
            ),
        };
    }


    private function textResponse(string $result, ResponseInterface $response): ResponseInterface
    {
        $response->getBody()->write($result);

        return $response->withHeader(
            'Content-Type',
            'text/plain; charset=UTF-8'
        );
    }


    private function jsonResponse(mixed $result, ResponseInterface $response): ResponseInterface
    {
        $response->getBody()->write(
            json_encode(
                ($result instanceof JsonResponse) ? $result->getContent() : $result,
                JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT
            )
        );
        return $response
            ->withStatus(
                ($result instanceof JsonResponse)
                ? $result->getStatusCode()
                : 200
            )
            ->withHeader(
                "Content-Type",
                "application/json; charset=UTF-8"
            );
    }


    private function htmlResponse(HtmlResponse $result, ResponseInterface $response): ResponseInterface
    {
        $response->getBody()->write(
            $result->getContent()
        );

        return $response
            ->withStatus(
                $result->getStatusCode()
            )
            ->withHeader(
                'Content-Type',
                'text/html; charset=UTF-8'
            );
    }
}
