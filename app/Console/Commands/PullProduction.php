<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Process;
use Illuminate\Support\Facades\Storage;

class PullProduction extends Command
{
    private const LOCAL_DIRECTORY = 'production';

    /**
     * @var string
     */
    protected $signature = 'app:pull-production
        {--skip-restore : Copy the dumps and uploads without loading the database}
        {--force : Skip the restore confirmation}';

    /**
     * @var string
     */
    protected $description = 'Copy the database backups and uploads from production to this machine and load the latest dump';

    public function handle(): int
    {
        if (app()->environment('production')) {
            $this->error('This command copies production to a local machine and cannot run in production.');

            return self::FAILURE;
        }

        $ssh = (string) config('backup.production.ssh');
        $path = rtrim((string) config('backup.production.path'), '/');
        $php = (string) config('backup.production.php');
        $disk = Storage::disk('local');

        $disk->makeDirectory(self::LOCAL_DIRECTORY);

        $steps = [
            'Fresh backup on the server' => ['ssh', $ssh, "cd {$path}/current && {$php} artisan app:backup-database"],
            'Copy the database backups' => ['rsync', '-az', "{$ssh}:{$path}/shared/storage/app/private/backups/", $disk->path(self::LOCAL_DIRECTORY).'/'],
            'Copy the uploaded files' => ['rsync', '-az', "{$ssh}:{$path}/shared/storage/app/public/", storage_path('app/public').'/'],
        ];

        foreach ($steps as $label => $command) {
            $this->info($label);

            $result = Process::timeout(900)->run($command);

            if ($result->failed()) {
                $this->error("{$label} failed: ".trim($result->errorOutput()));

                return self::FAILURE;
            }
        }

        if ($this->option('skip-restore')) {
            return self::SUCCESS;
        }

        $latest = collect($disk->files(self::LOCAL_DIRECTORY))
            ->filter(fn (string $file): bool => str_ends_with($file, '.sql.gz'))
            ->sort()
            ->last();

        if ($latest === null) {
            $this->error('No dump was copied from the server.');

            return self::FAILURE;
        }

        return $this->call('app:restore-database', [
            'path' => $latest,
            '--connection' => config('backup.local_connection'),
            '--database' => config('backup.local_database'),
            '--create' => true,
            '--force' => (bool) $this->option('force'),
        ]);
    }
}
