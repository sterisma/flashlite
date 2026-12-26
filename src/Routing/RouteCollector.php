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
 *  RouteCollector.php
 * 
 * @author Galih Sterisma (https://github.com/sterisma)
 * @since 1.0.0
*/

declare(strict_types=1);

namespace Sterisma\Flashlite\Routing;

use Sterisma\Flashlite\Routing\Router;

/**
 * Pengumpul Route(s).
*/
class RouteCollector
{
    private array $middlewares = [];

    public function __construct(
        private Router $router,
        private string $prefix = ''
    ) {}

    /**
     * Mengelompokan route(s) ke dalam prefix yang sama.
    */
    public function group(
        string $prefix,
        callable $callback
    ): self {

        $group = new self(
            $this->router,
            $this->prefix . $prefix
        );

        $callback($group);

        return $group;
    }

    /**
     * Menambahkan route.
    */
    public function add(string $method, string $path, mixed $handler): Route
    {
        $route = new Route(
            strtoupper($method),
            $this->normalizePath($this->prefix . $path),
            $handler
        );

        $route->middleware($this->middlewares);

        $this->router->add($route);

        return $route;
    }

    /**
     * Menambah route dengan method GET.
    */
    public function get(
        string $path,
        mixed $handler
    ): Route {
        return $this->add(
            'GET',
            $path,
            $handler
        );
    }

    /**
     * Menambah route dengan method POST.
    */
    public function post(
        string $path,
        mixed $handler
    ): Route {

        return $this->add(
            'POST',
            $path,
            $handler
        );
    }

    /**
     * Menambah route dengan method PUT.
    */
    public function put(
        string $path,
        mixed $handler
    ): Route {

        return $this->add(
            'PUT',
            $path,
            $handler
        );
    }

    /**
     * Menambah route dengan method DELETE.
    */
    public function delete(
        string $path,
        mixed $handler
    ): Route {

        return $this->add(
            'DELETE',
            $path,
            $handler
        );
    }

    /**
     * Menambahkan middleware(s) pada level group.
     * 
     * middleware(s) pada level ini akan dieksekusi setelah middleware pada level global.
    */
    public function middleware(string|array $middlewares): static
    {
        foreach ((array)$middlewares as $middleware) {
            $this->middlewares[] = $middleware;
        }

        return $this;
    }

    /**
     * Mengembalikan semua middlewares yang terpasang pada group.
    */
    public function getMiddlewares(): array
    {
        return $this->middlewares;
    }

    /**
     * Menormalisai uri terhadap trailing slash.
    */
    private function normalizePath(
        string $path
    ): string {
        if ($path === '/') return '/';
        return '/' . trim(
            $path,
            '/'
        );
    }
}
