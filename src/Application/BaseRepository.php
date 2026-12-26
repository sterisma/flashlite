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
 *  BaseRepository.php
 * 
 * @author Galih Sterisma (https://github.com/sterisma)
 * @since 1.0.0
 */

namespace Sterisma\Flashlite\Application;

use PDO;
use Sterisma\Flashlite\Database\QueryBuilder;
use Sterisma\Flashlite\Database\Hydration\Hydrator;

abstract class BaseRepository
{
    public function __construct(
        protected readonly PDO $connection,
        protected readonly Hydrator $hydrator
    ) {}

    /**
     * Mendefinisikan table repository.
     */
    abstract protected function table(): string;

    /**
     * Mendefinisikan nama kelas DTO.
     */
    abstract protected function dto(): string;

    /**
     * Mengembalikan QueryBuilder.
     */
    protected function queryBuilder(): QueryBuilder
    {
        return new QueryBuilder(
            $this->connection
        );
    }

    /**
     * Mengeksekusi raw SELECT query.
     */
    protected function query(
        string $sql,
        array $bindings = []
    ): array {

        $statement =
            $this->connection->prepare(
                $sql
            );

        $statement->execute(
            $bindings
        );

        return $statement->fetchAll();
    }

    /**
     * Mengembalikan satu row dari hasil query.
     */
    protected function fetchOne(
        string $sql,
        array $bindings = []
    ): ?array {

        $statement =
            $this->connection->prepare(
                $sql
            );

        $statement->execute(
            $bindings
        );

        $row = $statement->fetch();

        return $row ?: null;
    }

    /**
     * Mengembalikan semua row hasil query.
     */
    protected function fetchAll(
        string $sql,
        array $bindings = []
    ): array {

        return $this->query(
            $sql,
            $bindings
        );
    }

    /**
     * Mengeksekusi INSERT, UPDATE, atau DELETE.
     */
    protected function execute(
        string $sql,
        array $bindings = []
    ): int {

        $statement =
            $this->connection->prepare(
                $sql
            );

        $statement->execute(
            $bindings
        );

        return $statement->rowCount();
    }

    /**
     * Memulai transaction
    */
    protected function beginTransaction()
    {
        $this->connection->beginTransaction();
    }

    /**
     * Mengembalikan TRUE jika ada active transaction
     * FALSE jika sebaliknya.
    */
    protected function inTransaction()
    {
        return $this->connection->inTransaction();
    }

    /**
     * Membatalkan transaksi
    */
    protected function rollback()
    {
        if ($this->inTransaction())
            $this->connection->rollBack();
    }

    /**
     * Menyetujui transaksi
    */
    protected function commit()
    {
        if ($this->inTransaction())
            $this->connection->commit();
    }

    /**
     * Merubah satu hasil query menjadi single objek DTO.
     */
    protected function hydrate(
        array $row
    ): object {

        return $this->hydrator->hydrate(
            $this->dto(),
            $row
        );
    }

    /**
     * Merubah semua hasil query menjadi objek DTO.
     */
    protected function hydrateCollection(
        array $rows
    ): array {

        return $this->hydrator
            ->hydrateCollection(
                $this->dto(),
                $rows
            );
    }
}
