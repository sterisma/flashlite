# Flashlite

<img src="./flashlite.png" alt="Flashlite logo" height="120">

**Flashlite** is a lightweight PHP framework distributed as a Composer package. Flashlite helps you build web applications with routing, middleware, controllers, repositories, configuration, and a CLI to accelerate your development workflow.

## Requirements

- PHP with CLI support. Minimum supported PHP version is **8.1**.
- [Composer](https://getcomposer.org/) for dependency management.

## Download

Currently, Flashlite is only available as a `.zip` archive.  
You can download it from the repository: https://github.com/sterisma/flashlite

## Installation

Create your own PHP application directory:

```bash
mkdir my-app
cd my-app
```

Initialize your PHP application with Composer:

```bash
composer init
```

> You will be prompted to enter some information regarding your application.

Afterward, Composer will generate a `composer.json` file that looks something like this:

```json
{
  "name": "yourname/my-app",
  "autoload": {
    "psr-4": {
      "App\\": "src/"
    }
  },
  "require": {}
}
```

Add the `repositories` configuration parameter at the very end so that it looks like this:

```json
{
  "name": "yourname/my-app",
  "autoload": {
    "psr-4": {
      "App\\": "src/"
    }
  },
  "require": {},
  "repositories": [
    {
      "type": "path",
      "url": "../path/to/your/flashlite",
      "options": {
        "symlink": false,
        "reference": "none"
      }
    }
  ]
}
```

Then Flashlite can be installed using the following command:

```bash
composer require sterisma/flashlite
```

## Flashlite Console

In the Flashlite development repository, the CLI is available via `bin/flash`.

```bash
php ./vendor/bin/flash list
```

**Package integration requirement:** The distributed CLI must use the **user's project** working directory as the project root, not the library's installation directory.

## Quick Start

Once Flashlite is installed and the CLI is available, run the following commands from your application root:

```bash
php ./vendor/bin/flash init
php ./vendor/bin/flash serve
```

Open [http://localhost:8100](http://localhost:8100).

The `init` command creates the `public/index.php` front controller from Flashlite's built-in stub. The generated application registers `$app->sayHello()` as a welcome route so you can verify that the framework is running before creating your own routes.

To use a custom document root:

```bash
php ./vendor/bin/flash init web
php ./vendor/bin/flash serve --root=web
```

The `init` command **will not overwrite** an existing `index.php` file.

> The examples above assume the Composer package exposes the CLI executable. If the installed version does not do so yet, use the correct executable path. In the Flashlite source repository, the equivalent command is `php ./bin/flash`.

## Application Structure

An application using Flashlite can be structured as follows:

```text
my-app/
├── src/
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

Currently, `flash init` **only creates the selected document root directory along with `index.php`**. Other application directories in the example above need to be created as needed; not all of them are generated automatically.

## Application Bootstrap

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
$app->config('logger.path', dirname(__DIR__) . '/src/storage/logs/app.log');
$app->config('view.path', dirname(__DIR__) . '/src/Views');

$app->middleware(CorsMiddleware::class);
$app->sayHello();
$app->loadRoutesFromDirectory(dirname(__DIR__) . '/src/Routes');
$app->run();
```

This front controller:

1. Loads the Composer autoloader.
2. Creates a Flashlite application instance with your application's root directory.
3. Configures debugging, logging, and view paths.
4. Registers the CORS middleware and the welcome route.
5. Loads application routes and begins handling requests.

Make sure the `src/Routes` directory is available if the version of Flashlite being used requires it to exist.

## Flashlite CLI

Flashlite provides commands to initialize applications, generate application components, and run a local development server.

```bash
php ./vendor/bin/flash list
```

| Command           | Description                                |
| ----------------- | ------------------------------------------ |
| `list`            | Displays a list of available commands      |
| `init [root]`     | Creates the application front controller   |
| `config:database` | Generates database configuration           |
| `make:controller` | Creates a controller                       |
| `make:repo`       | Creates a repository                       |
| `make:dto`        | Creates a DTO                              |
| `make:route`      | Creates a route group                      |
| `make:view`       | Creates a view                             |
| `make:api`        | Generates an API scaffold                  |
| `make:middleware` | Creates a middleware                       |
| `make:config`     | Creates a custom application config file   |
| `serve`           | Runs the PHP development server            |

### Initializing the Application

```bash
php ./vendor/bin/flash init
php ./vendor/bin/flash init .
php ./vendor/bin/flash init web
```

- Both `init` and `init .` use the default `public` document root.
- A custom document root name must be a single directory name containing only letters, numbers, underscores, or hyphens.
- Existing entry point files will not be overwritten.

### Running the Development Server

```bash
php ./vendor/bin/flash serve
php ./vendor/bin/flash serve --port=8000
php ./vendor/bin/flash serve --host=127.0.0.1 --port=8000 --root=web
```

| Option   | Default     | Description               |
| -------- | ----------- | ------------------------- |
| `--host` | `localhost` | Server bind address       |
| `--port` | `8100`      | Server port               |
| `--root` | `public`    | Application document root |

Options support both `--port=8000` and `--port 8000` formats. Valid port values are **1 to 65535**.

For testing from other devices on a trusted local network, you can use `--host=0.0.0.0`. **The PHP built-in server is intended for development only, not for production environments.**

### Creating a Controller

```bash
php ./vendor/bin/flash make:controller User
php ./vendor/bin/flash make:controller UserController
```

Both commands generate a `UserController` class. Flashlite reads the PSR-4 configuration in your application's `composer.json` to determine the namespace and file location. The controller name must start with a capital letter and may only contain letters, numbers, and underscores.

Other `make:*` commands generate application components according to their respective types. Specific parameters follow the command implementation in the installed version of Flashlite.

## Composer Autoloading for Your Application

Flashlite's component generators read the PSR-4 mapping from your application's `composer.json`. Example configuration:

```json
{
  "autoload": {
    "psr-4": {
      "App\\": "src/"
    }
  }
}
```

This example is **only the autoload section**, not the entire content of `composer.json`. Keep the dependencies generated by Composer during installation, then run:

```bash
composer dump-autoload
```

Your application's namespace and directory may differ. Flashlite's generators use the first PSR-4 mapping from the project's Composer configuration.

## Troubleshooting

**`File already exists [...]`**  
Flashlite will not overwrite existing files. Choose another document root or manage the existing file manually.

**`Document root '...' does not exist.`**  
Create the directory via `flash init <root>` or select an existing document root.

**`composer.json not found`**  
Run the CLI from the application root containing the `composer.json` file.

**`vendor/bin/flash` not found**  
Check whether the installed Flashlite package declares the executable via Composer's `bin` property. The `bin/flash` path from the development repository is not automatically available in user applications until the executable is properly published.

**Port already in use**  
Choose another port, for example `php ./vendor/bin/flash serve --port=8001`.

**Route or view directory not found**  
Create the required `src/Routes` and `src/Views` directories, or adjust the paths in the application bootstrap.

## License

Please refer to the license file distributed with the Flashlite package for terms of use.