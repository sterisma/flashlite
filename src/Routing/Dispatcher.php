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
 *  Dispatcher.php
 * 
 * @author Galih Sterisma (https://github.com/sterisma)
 * @since 1.0.0
 */

declare(strict_types=1);

namespace Sterisma\Flashlite\Routing;

use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use ReflectionFunction;
use Sterisma\Flashlite\Container\ContainerInterface;
use Sterisma\Flashlite\Http\ResponseNormalizer;
use Sterisma\Flashlite\Routing\RouteMatch;

/**
 * Penerima dan Pengelola Request.
 */
class Dispatcher
{
    public function __construct(
        private readonly ContainerInterface $container,
        private readonly ResponseNormalizer $normalizer
    ) {}

    public function dispatch(
        RouteMatch $match,
        ServerRequestInterface $request,
        ResponseInterface $response
    ): mixed {

        $route = $match->getRoute();

        $handler = $route->handler;

        if (is_array($handler)) {
            [$class, $method] = $handler;

            $controller = $this->container->get($class);

            $args = $this->resolveMethodArguments(
                $controller,
                $method,
                $request,
                $response,
                $match->getParams()
            );

            $result = $controller->$method(...$args);
        } else {
            $args = $this->resolveClosureArguments(
                $handler,
                $request,
                $response,
                $match->getParams()
            );

            // $result = call_user_func($handler);
            $result = $handler(...$args);
        }

        return $this->normalizer->normalize(
            $result,
            $response
        );
    }

    private function resolveMethodArguments(
        object $controller,
        string $method,
        ServerRequestInterface $request,
        ResponseInterface $response,
        array $params
    ): array {

        $reflection = new \ReflectionMethod(
            $controller,
            $method
        );

        $arguments = [];

        foreach ($reflection->getParameters() as $parameter) {
            $arguments[] = $this->resolveParameter(
                $parameter,
                $request,
                $response,
                $params
            );
        }

        return $arguments;
    }

    private function resolveClosureArguments(
        \Closure $closure,
        ServerRequestInterface $request,
        ResponseInterface $response,
        array $routeParams
    ): array {
        $reflection = new ReflectionFunction($closure);

        return array_map(
            fn(\ReflectionParameter $parameter)
            => $this->resolveParameter(
                $parameter,
                $request,
                $response,
                $routeParams
            ),
            $reflection->getParameters()
        );
    }

    private function resolveParameter(
        \ReflectionParameter $parameter,
        ServerRequestInterface $request,
        ResponseInterface $response,
        array $params
    ): mixed {

        $type = $parameter->getType();

        if (!$type instanceof \ReflectionNamedType) {
            return null;
        }

        $typeName = $type->getName();

        if ($type->isBuiltin()) {
            $value = $params[$parameter->getName()] ?? null;
            return $this->castBuiltinType($typeName, $value);
        }

        return match (true) {
            $typeName === ServerRequestInterface::class => $request,
            $typeName === ResponseInterface::class => $response,
            !$type->isBuiltin() => $this->container->get($typeName),
            default => $params[$parameter->getName()] ?? null,
        };
    }

    private function castBuiltinType(string $type, string $value): mixed
    {
        return match ($type) {
            'int' => (int) $value,
            'float' => (float) $value,
            'bool' => filter_var($value, FILTER_VALIDATE_BOOL),
            default => $value,
        };
    }
}
