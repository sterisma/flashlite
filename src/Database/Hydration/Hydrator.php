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
 *  Hydrator.php
 * 
 * @author Galih Sterisma (https://github.com/sterisma)
 * @since 1.0.0
*/

declare(strict_types=1);

namespace Sterisma\Flashlite\Database\Hydration;

use ReflectionClass;
use ReflectionParameter;

final class Hydrator
{
    /**
     * Merubah input array menjadi single objek DTO.
    */
    public function hydrate(string $class, array $data): object
    {
        $reflection = new ReflectionClass($class);

        $constructor = $reflection->getConstructor();

        if (!$constructor) return new $class();

        $arguments = array_map(
            function (ReflectionParameter $parameter)
            use ($data) {
                return $data[$parameter->getName()] ?? null;
            },
            $constructor->getParameters()
        );

        return $reflection->newInstance(...$arguments);
    }

    /**
     * Merubah input array menjadi multiple objek DTO. 
    */
    public function hydrateCollection(string $class, array $rows): array
    {
        return array_map(
            fn(array $row) => $this->hydrate(
                $class,
                $row
            ),
            $rows
        );
    }
}
