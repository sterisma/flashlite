<?php

namespace Sterisma\Flashlite\Console\Commands;

use InvalidArgumentException;
use Sterisma\Flashlite\Console\Command;
use Sterisma\Flashlite\Console\Kernel;

final class ServeCommand
extends Command
{
    private const DEFAULT_HOST = 'localhost';
    private const DEFAULT_PORT = 8100;
    private const DEFAULT_ROOT = 'public';

    public function __construct(
        private readonly Kernel $kernel
    ) {}

    public function signature(): string
    {
        return 'serve';
    }

    public function description(): string
    {
        return 'Start development server';
    }

    public function handle(array $arguments = []): int
    {
        try {
            $options = $this->parseOptions($arguments);

            $host = $options['host'];
            $port = $options['port'];
            $root = $options['root'];

            $php = $this->kernel->phpBinary();

            $documentRoot = realpath($root);

            if ($documentRoot === false || !is_dir($documentRoot)) {
                throw new InvalidArgumentException(
                    "Document root '{$root}' does not exists."
                );
            }

            $address = "{$host}:{$port}";

            $this->success('Flashlite development server');

            echo PHP_EOL;
            echo "URL           : http://{$address}" . PHP_EOL;
            echo "Document Root : {$documentRoot}" . PHP_EOL;
            echo PHP_EOL;
            echo "Press Ctrl+C to stop the server." . PHP_EOL;
            echo PHP_EOL;

            $command = sprintf(
                '%s -S %s -t %s',
                escapeshellarg($php),
                escapeshellarg($address),
                escapeshellarg($documentRoot)
            );

            passthru($command, $exitCode);

            return $exitCode;
        } catch (InvalidArgumentException $exception) {
            echo $exception->getMessage() . PHP_EOL;

            return 1;
        }
    }

    /**
     * Parse CLI options.
     *
     * Supported:
     *
     * --host
     * --port 8000
     * --port=8000
     * --root public
     * --root=public
     */
    private function parseOptions(array $arguments): array
    {
        $options = [
            'host' => self::DEFAULT_HOST,
            'port' => self::DEFAULT_PORT,
            'root' => self::DEFAULT_ROOT,
        ];

        $count = count($arguments);

        for ($i = 0; $i < $count; $i++) {

            $argument = $arguments[$i];

            if (!str_starts_with($argument, '--')) {
                throw new InvalidArgumentException(
                    "Unexpected argument: {$argument}"
                );
            }

            $parts = explode('=', $argument, 2);

            $name = substr($parts[0], 2);

            if (!in_array($name, ['host', 'port', 'root'], true)) {
                throw new InvalidArgumentException(
                    "Unknown option: --{$name}"
                );
            }

            if (isset($parts[1])) {

                $value = $parts[1];
            } else {

                if (
                    !isset($arguments[$i + 1])
                    || str_starts_with($arguments[$i + 1], '--')
                ) {

                    throw new InvalidArgumentException(
                        "Missing value for --{$name}"
                    );
                }

                $value = $arguments[++$i];
            }

            if ($value === '') {
                throw new InvalidArgumentException(
                    "Empty value for --{$name}"
                );
            }

            if ($name === 'host') {
                if (
                    !filter_var($value, FILTER_VALIDATE_IP) &&
                    $value !== 'localhost'
                ) {
                    throw new InvalidArgumentException(
                        "Invalid host: {$value}"
                    );
                }

                $options['host'] = $value;

            } elseif ($name === 'port') {

                if (!ctype_digit($value)) {
                    throw new InvalidArgumentException(
                        'Port must be a valid integer.'
                    );
                }

                $port = (int) $value;

                if ($port < 1 || $port > 65535) {
                    throw new InvalidArgumentException(
                        'Port must be between 1 and 65535.'
                    );
                }

                $options['port'] = $port;
            } else {
                $options['root'] = $value;
            }
        }

        return $options;
    }
}
