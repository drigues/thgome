<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Process;
use Illuminate\Support\Facades\Storage;

class BackupDatabase extends Command
{
    private const DIRECTORY = 'backups';

    private const BACKUPS_TO_KEEP = 14;

    /**
     * @var string
     */
    protected $signature = 'app:backup-database {--connection= : Database connection to dump (defaults to the default connection)}';

    /**
     * @var string
     */
    protected $description = 'Dump the MySQL database into a gzipped file on the local disk and keep the 14 most recent copies';

    public function handle(): int
    {
        $connectionName = $this->option('connection') ?: config('database.default');

        /** @var array{driver?: string, host?: string, port?: string|int, database?: string, username?: string, password?: string}|null $connection */
        $connection = config("database.connections.{$connectionName}");

        if (! in_array($connection['driver'] ?? null, ['mysql', 'mariadb'], true)) {
            $this->error("Connection [{$connectionName}] is not a MySQL connection.");

            return self::FAILURE;
        }

        $result = Process::timeout(300)
            ->env(['MYSQL_PWD' => (string) ($connection['password'] ?? '')])
            ->run([
                'mysqldump',
                '--host='.($connection['host'] ?? '127.0.0.1'),
                '--port='.($connection['port'] ?? '3306'),
                '--user='.($connection['username'] ?? ''),
                '--single-transaction',
                '--quick',
                '--no-tablespaces',
                (string) ($connection['database'] ?? ''),
            ]);

        if ($result->failed()) {
            $this->error('mysqldump failed: '.trim($result->errorOutput()));

            return self::FAILURE;
        }

        $path = self::DIRECTORY.'/thgo-'.now()->format('Y-m-d-His').'.sql.gz';

        Storage::disk('local')->put($path, gzencode($result->output(), 9));

        $this->pruneOldBackups();

        $this->info("Backup written to {$path}");

        return self::SUCCESS;
    }

    private function pruneOldBackups(): void
    {
        $disk = Storage::disk('local');

        $outdated = collect($disk->files(self::DIRECTORY))
            ->filter(fn (string $file): bool => str_ends_with($file, '.sql.gz'))
            ->sort()
            ->values()
            ->slice(0, -self::BACKUPS_TO_KEEP);

        $outdated->each(fn (string $file): bool => $disk->delete($file));
    }
}
