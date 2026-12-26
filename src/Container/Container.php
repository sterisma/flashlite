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
 *  Container.php
 * 
 * @author Galih Sterisma (https://github.com/sterisma)
 * @since 1.0.0
*/

declare(strict_types=1);

namespace Sterisma\Flashlite\Container;

use Override;
use Sterisma\Flashlite\Container\ContainerInterface;

/**
 * Dependensi Injection Container
*/
class Container implements ContainerInterface
{
    private array $entries = [];
    private array $instances = [];

    /**
     * Menambahkan entri ke dalam container.
    */
    #[Override]
    public function set(string $id, mixed $entry): void
    {
        $this->entries[$id] = $entry;
    }


    /**
     * Mengembalikan entri dalam container yang cocok dengan $id.
    */
    public function get(string $id): mixed
    {

        if (isset($this->instances[$id])) {
            return $this->instances[$id];
        }

        if ($this->has($id)) {
            $resolved = $this->resolve($this->entries[$id]);

            if (is_object($resolved)) {
                $this->instances[$id] = $resolved;
            }

            return $resolved;
        }

        return $this->build($id);
    }

    /**
     * Menyesuaikan entri menjadi bentuk/class/type yang seharusnya.
    */
    private function resolve(mixed $entry): mixed
    {
        return match (true) {
            $entry instanceof \Closure => $entry($this),
            is_string($entry) && class_exists($entry) => $this->build($entry),
            default => $entry,
        };
    }

    /**
     * Mengecek apakah entri dengan $id ada di dalam container.
    */
    public function has(string $id): bool
    {
        return isset($this->entries[$id]);
    }

    /**
     * Membangun class beserta dependensinya.
    */
    private function build(string $class)
    {
        $reflection = new \ReflectionClass($class);

        if (!$reflection->isInstantiable()) {
            throw new \RuntimeException(
                sprintf(
                    'Class [%s] is not instantiable.',
                    $class
                )
            );
        }

        $constructor = $reflection->getConstructor();
        if (!$constructor) return new $class;

        $dependencies = array_map(
            fn(\ReflectionParameter $parameter) => $this->resolveParameter(
                $parameter
            ),
            $constructor->getParameters()
        );


        return $reflection->newInstanceArgs(
            $dependencies
        );
    }

    /**
     * Mengembalikan parameter(s) yang dibutuhkan oleh sebuah entri untuk membangun kelas.
    */
    private function resolveParameter(\ReflectionParameter $parameter): mixed
    {
        $type = $parameter->getType();
        if (!$type instanceof \ReflectionNamedType) {
            throw new \RuntimeException(
                sprintf(
                    'Cannot resolve parameter [%s]',
                    $parameter->getName()
                )
            );
        }

        if ($type->isBuiltin()) {
            throw new \RuntimeException(
                sprintf(
                    'Cannot autowire primitive parameter [%s]',
                    $parameter->getName()
                )
            );
        }

        return $this->get(
            $type->getName()
        );
    }
}
