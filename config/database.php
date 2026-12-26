<?php

return [

    'default' => 'pgsql',

    'connections' => [

        'pgsql' => [

            'driver' => env(
                'DB_DRIVER',
                'pgsql'
            ),

            'host' => env(
                'DB_HOST',
                'localhost'
            ),

            'port' => env(
                'DB_PORT',
                5432
            ),

            'database' => env(
                'DB_DATABASE'
            ),

            'username' => env(
                'DB_USERNAME'
            ),

            'password' => env(
                'DB_PASSWORD'
            ),

        ],

    ],

];