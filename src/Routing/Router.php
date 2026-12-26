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
 *  Router.php
 * 
 * @author Galih Sterisma (https://github.com/sterisma)
 * @since 1.0.0
*/

declare(strict_types=1);

namespace Sterisma\Flashlite\Routing;

use Sterisma\Flashlite\Routing\Route;
use Sterisma\Flashlite\Routing\RouteMatch;

/**
 * Penjaluran Route atau Endpoint.
*/
class Router
{
    /**
     * @property Route[] $routes
     */
    private array $routes = [];

    /**
     * Menormalisasi uri terhadap trailing slash.
    */
    private function normalizePath(string $path): string
    {
        if ($path === '/') return '/';

        return '/' . trim($path, '/');
    }

    /**
     * Menambahkan route.
    */
    public function add(Route $route): void
    {
        $this->routes[] = $route;
    }

    /**
     * Mencocokan route.
    */
    public function match(string $method, string $uri): ?RouteMatch
    {
        $uri = $this->normalizePath($uri);

        foreach ($this->routes as $route) {
            if ($route->getMethod() !== $method) {
                continue;
            }

            $match = $this->matchRoute($route, $uri);

            if ($match !== null) return $match;
        }

        return null;
    }

    /**
     * Mencocokan route dengan Regex.
    */
    private function matchRoute(Route $route, string $uri): ?RouteMatch
    {
        preg_match_all(
            '#\{([^}]+)\}#',
            $route->getPath(),
            $parameterNames
        );

        $parameterNames = $parameterNames[1] ?? [];

        $pattern = preg_replace(
            '#\{([^}]+)\}#',
            '([^/]+)',
            $route->getPath()
        );

        if (!preg_match(
            "#^{$pattern}$#",
            $uri,
            $matches
        )) {
            return null;
        }

        array_shift($matches);

        $params = [];

        foreach ($parameterNames as $index => $name) {
            $params[$name] = $matches[$index] ?? null;
        }

        return new RouteMatch(
            $route,
            $params
        );
    }
}
