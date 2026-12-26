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
 *  ConnectionManager.php
 * 
 * @author Galih Sterisma (https://github.com/sterisma)
 * @since 1.0.0
*/

declare(strict_types=1);

namespace Sterisma\Flashlite\Database;

use PDO;
use PDOException;
use RuntimeException;
use Sterisma\Flashlite\Config\ConfigRepository;

final class ConnectionManager
{
    private array $connections = [];

    public function __construct(
        private readonly ConfigRepository $config
    ) {}

    /**
     * Membuat koneksi ke database, lalu mengembalikan PDO.
     */
    public function connection(?string $name = null): PDO
    {
        $name ??= $this->config->get('database.default');

        if (isset($this->connections[$name]))
            return $this->connections[$name];

        $config = $this->config->get("database.connections.{$name}");

        if (!$config) {
            throw new \RuntimeException(
                sprintf(
                    'Database connection [%s] not configured.',
                    $name
                )
            );
        }

        try {
            $dsn = sprintf(
                '%s:host=%s;port=%s;dbname=%s',
                $config['driver'],
                $config['host'],
                $config['port'],
                $config['database']
            );

            return $this->connections[$name] = new PDO(
                $dsn,
                $config['username'],
                $config['password'],
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                ]
            );
        } catch (PDOException $th) {
            throw new RuntimeException(
                $th->getMessage(),
                500,
                $th
            );
        }
    }

    /**
     * Membuka Transaksi.
     */
    public function beginTransaction(?string $connection = null): bool
    {
        return $this->connection($connection)->beginTransaction();
    }

    /**
     * Menyelesaikan Transaksi Sukses.
     */
    public function commit(?string $connection = null): bool
    {
        return $this->connection($connection)->commit();
    }

    /**
     * Membatalkan Transaksi.
     */
    public function rollback(?string $connection = null): bool
    {
        return $this->connection($connection)->rollBack();
    }

    /**
     * Menjalankan Flow Transaksi. 
     * 
     * Otomatis Rollback saat transaksi gagal.
     */
    public function transaction(
        callable $callback,
        ?string $connection = null
    ): mixed {
        $pdo = $this->connection($connection);

        try {
            $pdo->beginTransaction();

            $result = $callback($pdo);

            $pdo->commit();

            return $result;
        } catch (\Throwable $th) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            throw $th;
        }
    }

    /**
     * Mengeksekusi query SELECT
     */
    public function query(
        string $sql,
        array $bindings = [],
        ?string $connection = null
    ): array {
        $statement = $this->connection($connection)->prepare($sql);

        $statement->execute($bindings);

        return $statement->fetchAll();
    }

    /**
     * Mengembalikan baris pertama dari hasil query.
     */
    public function first(
        string $sql,
        array $bindings = [],
        ?string $connection = null
    ): ?array {
        $statement = $this->connection($connection)->prepare($sql);

        $statement->execute($bindings);

        $row = $statement->fetch();

        return $row ?: null;
    }

    /**
     * Mengembalikan nilai Scalar.
     */
    public function scalar(
        string $sql,
        array $bindings = [],
        ?string $connection = null
    ): mixed {
        $statement = $this->connection($connection)->prepare($sql);

        $statement->execute($bindings);

        return $statement->fetchColumn();
    }

    /**
     * Mengeksekusi INSERT, UPDATE, atau DELETE.
     * 
     * Hasil query berupa int row count.
     */
    public function execute(
        string $sql,
        array $bindings = [],
        ?string $connection = null
    ): int {

        $statement = $this->connection($connection)->prepare($sql);

        $statement->execute($bindings);

        return $statement->rowCount();
    }

    /**
     * Mengembalikan Id yang terakhir.
     */
    public function lastInsertId(
        ?string $connection = null
    ): string|false {

        return $this->connection($connection)->lastInsertId();
    }
}
