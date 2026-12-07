<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Production server
    |--------------------------------------------------------------------------
    |
    | Used by app:pull-production to copy the latest database dump and the
    | uploaded files from production to this machine. Access is by SSH key.
    |
    */

    'production' => [
        'ssh' => env('PRODUCTION_SSH', 'forge@thgo.me'),
        'path' => env('PRODUCTION_PATH', '/home/forge/thgo.me'),
        'php' => env('PRODUCTION_PHP', 'php'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Local restore
    |--------------------------------------------------------------------------
    |
    | Connection and database that receive the production dump on this
    | machine. The database is created when it does not exist.
    |
    */

    'local_connection' => env('BACKUP_LOCAL_CONNECTION', 'mysql'),

    'local_database' => env('BACKUP_LOCAL_DATABASE', 'thgo'),

];
