<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Process;
use Illuminate\Support\Facades\Storage;

class RestoreDatabase extends Command
{
    /**
     * @var string
     */
    protected $signature = 'app:restore-database
        {path : Gzipped dump on the local disk, e.g. production/thgo-2026-12-07-030000.sql.gz}
        {--connection= : Database connection to load the dump into (defaults to the default connection)}
        {--database= : Database name to load into, instead of the one in the connection}
        {--create : Create the database first when it does not exist}
        {--force : Skip the confirmation}';

    /**
     * @var string
     */
    protected $description = 'Load a gzipped MySQL dump into a local database (never runs in production)';

    public function handle(): int
    {
        if (app()->environment('production')) {
            $this->error('Restoring a dump is not allowed in production.');

            return self::FAILURE;
        }

        $connectionName = $this->option('connection') ?: config('database.default');

        /** @var array{driver?: string, host?: string, port?: string|int, database?: string, username?: string, password?: string}|null $connection */
        $connection = config("database.connections.{$connectionName}");

        if (! in_array($connection['driver'] ?? null, ['mysql', 'mariadb'], true)) {
            $this->error("Connection [{$connectionName}] is not a MySQL connection.");

            return self::FAILURE;
        }

        $path = (string) $this->argument('path');
        $disk = Storage::disk('local');

        if (! $disk->exists($path)) {
            $this->error("Dump [{$path}] not found on the local disk.");

            return self::FAILURE;
        }

        $database = (string) ($this->option('database') ?: ($connection['database'] ?? ''));

        if (preg_match('/^[A-Za-z0-9_]+$/', $database) !== 1) {
            $this->error("Database name [{$database}] must contain only letters, digits and underscores.");

            return self::FAILURE;
        }

        if (! $this->option('force') && ! $this->confirm("Replace every table in database [{$database}] with this dump?")) {
            return self::FAILURE;
        }

        $dump = gzdecode((string) $disk->get($path));

        if ($dump === false) {
            $this->error("Dump [{$path}] is not a valid gzip file.");

            return self::FAILURE;
        }

        $client = [
            'mysql',
            '--host='.($connection['host'] ?? '127.0.0.1'),
            '--port='.($connection['port'] ?? '3306'),
            '--user='.($connection['username'] ?? ''),
        ];

        $environment = ['MYSQL_PWD' => (string) ($connection['password'] ?? '')];

        if ($this->option('create')) {
            $created = Process::env($environment)->run([
                ...$client,
                "--execute=CREATE DATABASE IF NOT EXISTS `{$database}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci",
            ]);

            if ($created->failed()) {
                $this->error('mysql failed: '.trim($created->errorOutput()));

                return self::FAILURE;
            }
        }

        $result = Process::timeout(600)
            ->env($environment)
            ->input($dump)
            ->run([...$client, $database]);

        if ($result->failed()) {
            $this->error('mysql failed: '.trim($result->errorOutput()));

            return self::FAILURE;
        }

        $this->info("Dump [{$path}] loaded into [{$database}].");

        return self::SUCCESS;
    }
}
