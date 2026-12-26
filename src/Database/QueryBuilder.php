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
 *  QueryBuilder.php
 * 
 * @author Galih Sterisma (https://github.com/sterisma)
 * @since 1.0.0
*/

declare(strict_types=1);

namespace Sterisma\Flashlite\Database;

use PDO;
use Sterisma\Flashlite\Database\Pagination\Pagination;

final class QueryBuilder
{
    private string $table;

    private array $columns = ['*'];

    private array $wheres = [];

    private array $joins = [];

    private array $bindings = [];

    private ?string $orderBy = null;

    private ?string $orderDirection = null;

    private ?int $limit = null;

    private ?int $offset = null;

    public function __construct(
        private readonly PDO $connection
    ) {}

    /**
     * Set table.
    */
    public function table(
        string $table
    ): static {

        $this->table = $table;

        return $this;
    }

    /**
     * Set kolom yang akan diquery.
    */
    public function select(
        array $columns
    ): static {

        $this->columns = $columns;

        return $this;
    }

    /**
     * Menambahkan WHERE kondisi pada query.
    */
    public function where(
        string $column,
        mixed $value,
        string $operator = '='
    ): static {

        $parameter =
            'p' . count(
                $this->bindings
            );

        $this->wheres[] = sprintf(
            '%s %s :%s',
            $column,
            $operator,
            $parameter
        );

        $this->bindings[$parameter] =
            $value;

        return $this;
    }

    /**
     * Menambahkan WHERE IN kondisi pada query.
    */
    public function whereIn(
        string $column,
        array $values
    ): static {

        $placeholders = [];

        foreach ($values as $value) {

            $parameter =
                'p' . count(
                    $this->bindings
                );

            $placeholders[] =
                ':' . $parameter;

            $this->bindings[$parameter] = $value;
        }

        $this->wheres[] =
            sprintf(
                '%s IN (%s)',
                $column,
                implode(
                    ', ',
                    $placeholders
                )
            );

        return $this;
    }

    /**
     * Menambahkan IS NULL kondisi pada query.
    */
    public function whereNull(
        string $column
    ): static {

        $this->wheres[] =
            "{$column} IS NULL";

        return $this;
    }

    /**
     * Menambahkan klausa INNER JOIN pada query.
    */
    public function join(
        string $table,
        string $first,
        string $operator,
        string $second
    ): static {

        $this->joins[] = sprintf(
            'INNER JOIN %s ON %s %s %s',
            $table,
            $first,
            $operator,
            $second
        );

        return $this;
    }

    /**
     * Menambahkan klausa LEFT JOIN pada query.
    */
    public function leftJoin(
        string $table,
        string $first,
        string $operator,
        string $second
    ): static {

        $this->joins[] = sprintf(
            'LEFT JOIN %s ON %s %s %s',
            $table,
            $first,
            $operator,
            $second
        );

        return $this;
    }

    /**
     * Menambahkan klausa RIGHT JOIN pada query.
    */
    public function rightJoin(
        string $table,
        string $first,
        string $operator,
        string $second
    ): static {

        $this->joins[] = sprintf(
            'RIGHT JOIN %s ON %s %s %s',
            $table,
            $first,
            $operator,
            $second
        );

        return $this;
    }

    /**
     * Menambahkan klausa ORDER BY pada query.
    */
    public function orderBy(
        string $column,
        string $direction = 'ASC'
    ): static {

        $this->orderBy = $column;

        $this->orderDirection =
            strtoupper($direction);

        return $this;
    }

    /**
     * Menambahkan klausa LIMIT pada query.
     * 
     * Sekaligus membatasi hasil query.
    */
    public function limit(
        int $limit
    ): static {

        $this->limit = $limit;

        return $this;
    }

    /**
     * Menambahkan klausa OFFSET pada query.
     * 
     * Sekaligus mendefinisikan row offset.
    */
    public function offset(
        int $offset
    ): static {

        $this->offset = $offset;

        return $this;
    }

    /**
     * Mengeksekusi query dan mengembalikan semua hasil.
    */
    public function get(): array
    {
        $statement =
            $this->connection->prepare(
                $this->toSql()
            );

        $statement->execute(
            $this->bindings
        );

        return $statement->fetchAll();
    }

    /**
     * Mengeksekusi query dan mengembalikan row pertama dari hasil.
    */
    public function first(): ?array
    {
        $this->limit(1);

        $result = $this->get();

        return $result[0] ?? null;
    }

    /**
     * Mengeksekusi query dan mengembalikan hasil yang sudah dipaginasi.
    */
    public function paginate(
        int $page = 1,
        int $perPage = 15
    ): Pagination {

        $countSql =
            sprintf(
                'SELECT COUNT(*) FROM %s',
                $this->table
            );

        $total = (int)
        $this->connection
            ->query($countSql)
            ->fetchColumn();

        $offset =
            ($page - 1)
            * $perPage;

        $items = $this
            ->limit($perPage)
            ->offset($offset)
            ->get();

        return new Pagination(
            $items,
            $page,
            $perPage,
            $total
        );
    }

    /**
     * Mengembalikan raw sql query.
    */
    private function toSql(): string
    {
        $sql = sprintf(
            'SELECT %s FROM %s',
            implode(
                ', ',
                $this->columns
            ),
            $this->table
        );

        if ($this->joins) {

            $sql .= ' '
                . implode(
                    ' ',
                    $this->joins
                );
        }

        if ($this->wheres) {

            $sql .= ' WHERE '
                . implode(
                    ' AND ',
                    $this->wheres
                );
        }


        if ($this->orderBy) {

            $sql .= sprintf(
                ' ORDER BY %s %s',
                $this->orderBy,
                $this->orderDirection
            );
        }

        if ($this->limit) {

            $sql .= sprintf(
                ' LIMIT %d',
                $this->limit
            );
        }


        if ($this->offset) {

            $sql .= sprintf(
                ' OFFSET %d',
                $this->offset
            );
        }

        return $sql;
    }
}
