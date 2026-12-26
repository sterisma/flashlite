# Flashlite

**Flashlite** is a lightweight PHP framework distributed as a Composer package. It helps you build web applications with routing, middleware, configuration, and a command-line tool for common development tasks.

Flashlite is designed to be **installed into your application**, not developed inside the framework's own source repository.

## Requirements

- PHP with CLI support. Flashlite's development server has been tested with PHP 8.5.12; the minimum supported PHP version should be checked against the published package's `composer.json`.
- [Composer](https://getcomposer.org/) for dependency management.

## Installation

Start in your own PHP application directory:

```bash
mkdir my-app
cd my-app
composer require YOUR_VENDOR/flashlite
```

Flashlite's console is exposed through `bin/flash` in the framework project used during development. For a Composer-installed application, the executable's location depends on how the package publishes its Composer binary. If Flashlite declares `bin/flash` in its package `composer.json`, Composer normally makes it available as `vendor/bin/flash`:

```bash
php vendor/bin/flash list
```

**Package integration requirement:** The published CLI must resolve the *consumer application's* working directory as its project root, not the installed library's directory. Confirm this behavior when packaging Flashlite.

## Quick start

Once Flashlite is installed and its CLI binary is available:

```bash
php vendor/bin/flash init
php vendor/bin/flash serve
```

Open [http://localhost:8100](http://localhost:8100).

`init` creates a `public/index.php` front controller from Flashlite's built-in stub. The generated application registers `$app->sayHello()` as a welcome route, so you can verify that the framework runs before defining your own routes.

To use a different document root:

```bash
php vendor/bin/flash init web
php vendor/bin/flash serve --root=web
```

The `init` command does not overwrite an existing `index.php`.

> The commands above assume the Composer package exposes the CLI binary. If your installed version does not, refer to its actual executable path. In the Flashlite source project, the equivalent command is `php ./bin/flash`.

## Application structure

An application using Flashlite can be organized like this:

```text
my-app/
├── app/
│   ├── Routes/
│   ├── Views/
│   └── storage/
│       └── logs/
├── public/
│   └── index.php
├── vendor/
│   ├── autoload.php
│   └── bin/flash
├── composer.json
└── composer.lock
```

`flash init` currently generates **only the selected document-root directory and `index.php`**. Create the other application directories as needed; they are not all scaffolded automatically.

## Application bootstrap

The generated front controller follows this pattern:

```php
<?php

declare(strict_types=1);

use Sterisma\Flashlite\Application\Flashlite;
use Sterisma\Flashlite\Middlewares\CorsMiddleware;

require dirname(__DIR__) . '/vendor/autoload.php';

$app = new Flashlite(dirname(__DIR__));

$app->config(
    'app.debug',
    filter_var($_ENV['APP_DEBUG'] ?? false, FILTER_VALIDATE_BOOLEAN)
);
$app->config(
    'log.enable',
    filter_var($_ENV['LOG_ENABLE'] ?? false, FILTER_VALIDATE_BOOLEAN)
);
$app->config('logger.path', dirname(__DIR__) . '/app/storage/logs/app.log');
$app->config('view.path', dirname(__DIR__) . '/app/Views');

$app->middleware(CorsMiddleware::class);
$app->sayHello();
$app->loadRoutesFromDirectory(dirname(__DIR__) . '/app/Routes');
$app->run();
```

This front controller:

1. Loads Composer's autoloader.
2. Creates the Flashlite application using your application's root directory.
3. Configures debugging, logging, and view paths.
4. Registers CORS middleware and the welcome route.
5. Loads your application's routes and starts handling requests.

Ensure `app/Routes` exists if your installed version requires that directory to be present.

## Flashlite CLI

Flashlite includes commands to initialize applications, generate application components, and run a local server.

```bash
php vendor/bin/flash list
```

| Command | Purpose |
| --- | --- |
| `list` | List available commands |
| `init [root]` | Generate an application front controller |
| `config:database` | Generate database configuration |
| `make:controller` | Create a controller |
| `make:repo` | Create a repository |
| `make:dto` | Create a DTO |
| `make:route` | Create a route group |
| `make:view` | Create a view |
| `make:api` | Generate an API scaffold |
| `make:middleware` | Create middleware |
| `make:config` | Create an application-defined configuration file |
| `serve` | Start the PHP development server |

### Initialize an application

```bash
php vendor/bin/flash init
php vendor/bin/flash init .
php vendor/bin/flash init web
```

- `init` and `init .` both use the default `public` document root.
- A custom root must be a single directory name containing letters, digits, underscores, or hyphens.
- Existing entry-point files are protected against overwriting.

### Start the development server

```bash
php vendor/bin/flash serve
php vendor/bin/flash serve --port=8000
php vendor/bin/flash serve --host=127.0.0.1 --port=8000 --root=web
```

| Option | Default | Description |
| --- | --- | --- |
| `--host` | `localhost` | Server bind address |
| `--port` | `8100` | Listening port |
| `--root` | `public` | Application document root |

Options accept both `--port=8000` and `--port 8000` syntax. Ports must be between 1 and 65535.

For testing from another device on a trusted local network, you can bind to `0.0.0.0`. **PHP's built-in server is for development only, not production use.**

### Generate a controller

```bash
php vendor/bin/flash make:controller User
php vendor/bin/flash make:controller UserController
```

Both forms produce a `UserController` class. The command uses your application's `composer.json` PSR-4 mapping to determine the generated namespace and destination. Controller names must begin with an uppercase letter and use only letters, digits, and underscores.

The other `make:*` commands generate their corresponding application components. Their specific parameters depend on the installed version's command implementations.

## Composer autoloading for your application

Flashlite's component generators read your application's PSR-4 autoload mapping. A possible application configuration is:

```json
{
  "autoload": {
    "psr-4": {
      "App\\": "app/"
    }
  }
}
```

This is an **example of the application's autoload section**, not a complete `composer.json`. Keep the dependencies Composer created during installation, then run:

```bash
composer dump-autoload
```

Your actual namespace and directory can differ; Flashlite's generators use the first PSR-4 mapping from your project's Composer configuration.

## Common issues

**`File already exists [...]`**  
Flashlite will not overwrite an existing generated file. Choose another document root or manage the existing file manually.

**`Document root '...' does not exist.`**  
Create the directory with `flash init <root>` or select an existing document root.

**`composer.json not found`**  
Run the CLI from your application directory, which must contain `composer.json`.

**`vendor/bin/flash` not found**  
Check whether the installed Flashlite package declares a Composer `bin` entry. Until the package publishes the executable, the development repository's `bin/flash` path is not automatically available in consumer projects.

**Port already in use**  
Run `php vendor/bin/flash serve --port=8001`.

**Missing route or view directories**  
Create the expected `app/Routes` and `app/Views` directories or adjust your bootstrap paths.

## Package maintainers

Before publishing Flashlite for other developers, verify that:

- Its `composer.json` defines the correct package name, PHP requirements, PSR-4 autoloading, and CLI `bin` entry.
- CLI commands operate relative to the **consumer project**, even when executed from `vendor/bin`.
- The installed package includes the stubs used by `init` and `make:*`.
- The generated front controller resolves the consumer project's `vendor/autoload.php`.
- A clean application can install the package, initialize a front controller, and serve the welcome route without relying on files from the Flashlite source repository.

## License

See the license distributed with the Flashlite package for its terms.
