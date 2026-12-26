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
 *  Flashlite.php
 * 
 * @author Galih Sterisma (https://github.com/sterisma)
 * @since 1.0.0
 */

declare(strict_types=1);

namespace Sterisma\Flashlite\Application;

use Nyholm\Psr7\Factory\Psr17Factory;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Sterisma\Flashlite\Config\ConfigLoader;
use Sterisma\Flashlite\Config\ConfigRepository;
use Sterisma\Flashlite\Container\Container;
use Sterisma\Flashlite\Container\ContainerInterface;
use Sterisma\Flashlite\Enviro\Environment;
use Sterisma\Flashlite\Enviro\EnvLoader;
use Sterisma\Flashlite\Exception\Handler\BootstrapExceptionHandler;
use Sterisma\Flashlite\Exception\Handler\ExceptionHandlerInterface;
use Sterisma\Flashlite\Exception\HttpExceptions\UriNotFoundException;
use Sterisma\Flashlite\Middlewares\ControllerHandler;
use Sterisma\Flashlite\Middlewares\MiddlewarePipeline;
use Sterisma\Flashlite\Provider\ServiceProviders\AppServiceProvider;
use Sterisma\Flashlite\Provider\ServiceProviders\DatabaseServiceProvider;
use Sterisma\Flashlite\Provider\ServiceProviders\ExceptionServiceProvider;
use Sterisma\Flashlite\Provider\ServiceProviders\HttpServiceProvider;
use Sterisma\Flashlite\Provider\ServiceProviders\LoggerServiceProvider;
use Sterisma\Flashlite\Provider\ServiceProviders\RoutingServiceProvider;
use Sterisma\Flashlite\Provider\ServiceProviders\ViewServiceProvider;
use Sterisma\Flashlite\Routing\Dispatcher;
use Sterisma\Flashlite\Routing\MiddlewareResolver;
use Sterisma\Flashlite\Routing\RouteCollector;
use Sterisma\Flashlite\Routing\Router;

require __DIR__ . "../../helpers.php";

/**
 * Application Main Class
 */
class Flashlite
{
    private static ContainerInterface $container;

    private string $basePath;

    private string $baseUrl;

    private Router $router;

    private Dispatcher $dispatcher;

    private array $middlewares = [];

    private array $systemProviders = [
        AppServiceProvider::class,
        HttpServiceProvider::class,
        RoutingServiceProvider::class,
        ViewServiceProvider::class,
        DatabaseServiceProvider::class,
        LoggerServiceProvider::class,
        ExceptionServiceProvider::class,
    ];

    public function __construct(?string $basePath = null)
    {
        $this->basePath = $basePath ?? dirname(__DIR__, 3);

        $this->baseUrl = $this->detectBaseUrl();

        $this->bootstrap();

        $this->router = self::$container->get(Router::class);

        $this->dispatcher = self::$container->get(Dispatcher::class);
    }

    public function getBasePath(): string
    {
        return $this->basePath;
    }

    /**
     * Mendeteksi Document Root secara mandiri.
     */
    private function detectBaseUrl(): string
    {
        return rtrim(
            str_replace(
                '\\',
                '/',
                dirname($_SERVER['SCRIPT_NAME'])
            ),
            '/'
        );
    }

    /**
     * Menormalisasi URI.
     */
    private function normalizeRequestPath(string $path): string
    {
        if ($this->baseUrl !== '' && str_starts_with($path, $this->baseUrl)) {
            $path = substr($path, strlen($this->baseUrl));
        }

        $path = '/' . trim($path, '/');

        return $path === '//' ? '/'  : $path;
    }

    /**
     * Facade method: class constructor.
     */
    public static function create(?string $basePath = null): self
    {
        return new self($basePath);
    }

    /**
     * Memanggil semua bootstrap.
     */
    private function bootstrap(): void
    {
        try {
            $this->bootstrapContainer();
            $this->bootstrapEnvironment();
            $this->bootstrapConfiguration();
            $this->bootstrapProviders();
        } catch (\Throwable $exception) {
            (new BootstrapExceptionHandler())->handle($exception);
        }
    }

    /**
     * Mempersiapkan container sehingga container bisa diakses di semua class.
     */
    private function bootstrapContainer(): void
    {
        $container = new Container();

        $container->set(ContainerInterface::class, $container);

        self::$container = $container;
    }

    /**
     * Membaca isi file .env sehingga bisa diakses secara global.
     */
    private function bootstrapEnvironment(): void
    {
        $loader = (new EnvLoader());

        $enviro = $loader->load($this->basePath . '/.env');

        self::$container->set(
            Environment::class,
            $enviro
        );
    }

    /**
     * Memanggil config(s).
     * 
     * method ini akan menggabungkan env config dan custom config.
     */
    private function bootstrapConfiguration(): void
    {
        $enviro = self::$container->get(Environment::class);

        $config = new ConfigRepository();

        (new ConfigLoader($enviro))->load(
            $this->basePath . '/config',
            $config
        );

        self::$container->set(
            ConfigRepository::class,
            $config
        );
    }

    /**
     * Memanggil provider(s).
     * 
     * method ini akan menggabungkan System Providers dan custom provider(s).
     */
    private function bootstrapProviders(): void
    {
        $config = self::$container->get(ConfigRepository::class);

        $providers = $config->get('providers', []);

        $providers = array_merge($this->systemProviders, $providers);

        foreach ($providers as $provider) {
            (new $provider(self::$container))->register();
        }
    }

    /**
     * Memanggil route(s) yang ada di dalam sebuah directory (folder).
     */
    public function loadRoutesFromDirectory(string $directory): void
    {

        foreach (glob($directory . '/*.php') as $file) {
            $app = $this;
            require $file;
        }
    }

    /**
     * Mengelompokan route(s) ke dalam prefix yang sama.
     */
    public function group(string $prefix, callable $callback): void
    {
        $collector = new RouteCollector(
            $this->router,
            $prefix
        );

        $callback($collector);
    }

    /**
     * Membuat route dengan method GET
     */
    public function get(string $path, mixed $handler): void
    {
        (new RouteCollector($this->router))->get($path, $handler);
    }

    /**
     * Membuat route dengan method POST
     */
    public function post(string $path, mixed $handler): void
    {
        (new RouteCollector($this->router))->post($path, $handler);
    }

    /**
     * Membuat route dengan method PUT
     */
    public function put(string $path, mixed $handler): void
    {
        (new RouteCollector($this->router))->put($path, $handler);
    }

    /**
     * Membuat route dengan method DELETE
     */
    public function delete(string $path, mixed $handler): void
    {
        (new RouteCollector($this->router))->delete($path, $handler);
    }

    /**
     * Handle request body
     */
    private function parseRequestBody(): mixed
    {
        $contentType =
            $_SERVER['CONTENT_TYPE']
            ?? '';

        if (
            str_contains(
                $contentType,
                'application/json'
            )
        ) {

            $payload = json_decode(
                file_get_contents(
                    'php://input'
                ),
                true
            );

            return json_last_error()
                === JSON_ERROR_NONE
                ? $payload
                : null;
        }

        return $_POST;
    }

    /**
     * Membuat server request
     */
    private function createRequest(): ServerRequestInterface
    {
        $factory = new Psr17Factory();

        $request = $factory->createServerRequest(
            $_SERVER['REQUEST_METHOD'],
            $_SERVER['REQUEST_URI']
        );

        $request = $request
            ->withQueryParams($_GET)
            ->withCookieParams($_COOKIE)
            ->withParsedBody(
                $this->parseRequestBody()
            );

        return $request;
    }

    /**
     * Menjalankan aplikasi.
     */
    public function run(): void
    {
        $factory = new Psr17Factory();

        // Create Request
        $request = $this->createRequest();

        // Prepare Response
        $response = $factory->createResponse();

        try {

            $path = $this->normalizeRequestPath($request->getUri()->getPath());

            // Matching route
            $match = $this->router->match(
                $request->getMethod(),
                $path
            );

            // Not match then 404
            if (!$match) {
                // $response->getBody()->write('404 Not Found');
                // $response = $response->withStatus(404);
                // $this->emit($response);
                // return;

                throw new UriNotFoundException();
            }

            // Set Request Attributes
            foreach ($match->getParams() as $name => $value) {
                $request = $request->withAttribute($name, $value);
            }

            //============ Middleware Pipeline ==============
            $handler = new ControllerHandler(
                $this->dispatcher,
                $match,
                $response
            );
            $route = $match->getRoute();
            $middlewares = (new MiddlewareResolver())
                ->resolve(
                    $this->middlewares,
                    $route
                );
            $middlewares = array_map(
                fn(string $middleware) =>
                $this->container()->get($middleware),
                $middlewares
            );
            $pipeline = new MiddlewarePipeline(
                $middlewares,
                $handler
            );


            $response = $pipeline->handle($request);
        } catch (\Throwable $exception) {
            /**@var ExceptionHandlerInterface $handler*/
            $handler = $this->container()
                ->get(
                    ExceptionHandlerInterface::class
                );

            $response = $handler->handle(
                $exception,
                $response
            );
        }
        //==============================================

        // send Response to client
        $this->emit($response);
    }

    /**
     * Mengirim Response ke client
     */
    private function emit(ResponseInterface $response): void
    {
        http_response_code($response->getStatusCode());

        foreach ($response->getHeaders() as $name => $values) {
            header(
                sprintf(
                    '%s: %s',
                    $name,
                    implode(', ', $values)
                ),
                false
            );
        }

        echo (string) $response->getBody();
    }

    /**
     * Mengembalikan nilai property container
     */
    public static function container(): ContainerInterface
    {
        return self::$container;
    }

    /**
     * Menambahkan config ke aplikasi
     */
    public function config(string $key, mixed $value): self
    {
        $this->container()
            ->get(ConfigRepository::class)
            ->set($key, $value);

        return $this;
    }

    /**
     * Menambahkan middleware ke aplikasi.
     * 
     * middleware yang ditambahkan melalui method ini akan dieksekusi dengan urutan pertama.
     */
    public function middleware(string $middleware): static
    {
        $this->middlewares[] = $middleware;

        return $this;
    }

    public function sayHello(?string $yourname = null): void
    {
        $this->get("", function () use ($yourname) {
            $name = ($yourname) ? $yourname : "World";
            $content = "<h1>Hello {$name}.</h1>";
            return html($content);
        });
    }
}
