<?php

use Illuminate\Process\PendingProcess;
use Illuminate\Support\Facades\Process;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    Storage::fake('local');

    config([
        'backup.production.ssh' => 'forge@example.test',
        'backup.production.path' => '/home/forge/example.test',
        'backup.production.php' => 'php8.4',
        'backup.local_connection' => 'restore_test',
        'backup.local_database' => 'thgo',
        'database.connections.restore_test' => [
            'driver' => 'mysql',
            'host' => '127.0.0.1',
            'port' => '3306',
            'database' => 'thgo_local',
            'username' => 'root',
            'password' => '',
        ],
    ]);
});

/**
 * @return array<int, string>
 */
function commandOf(PendingProcess $process): array
{
    return array_values((array) $process->command);
}

it('creates a fresh backup on the server, copies backups and uploads, then restores the latest dump', function () {
    Process::fake(function (PendingProcess $process) {
        if (commandOf($process)[0] === 'rsync' && str_ends_with(commandOf($process)[2], 'private/backups/')) {
            Storage::disk('local')->put('production/thgo-2026-12-06-030000.sql.gz', gzencode('-- old', 9));
            Storage::disk('local')->put('production/thgo-2026-12-07-101500.sql.gz', gzencode('-- latest', 9));
        }

        return Process::result();
    });

    $this->artisan('app:pull-production', ['--force' => true])->assertSuccessful();

    Process::assertRan(fn (PendingProcess $process): bool => commandOf($process) === [
        'ssh', 'forge@example.test',
        'cd /home/forge/example.test/current && php8.4 artisan app:backup-database',
    ]);

    Process::assertRan(fn (PendingProcess $process): bool => commandOf($process) === [
        'rsync', '-az',
        'forge@example.test:/home/forge/example.test/shared/storage/app/private/backups/',
        Storage::disk('local')->path('production').'/',
    ]);

    Process::assertRan(fn (PendingProcess $process): bool => commandOf($process) === [
        'rsync', '-az',
        'forge@example.test:/home/forge/example.test/shared/storage/app/public/',
        storage_path('app/public').'/',
    ]);

    Process::assertRan(fn (PendingProcess $process): bool => commandOf($process)[0] === 'mysql'
        && end($process->command) === 'thgo'
        && $process->input === '-- latest');
});

it('never deletes local files when copying', function () {
    Process::fake();

    $this->artisan('app:pull-production', ['--force' => true, '--skip-restore' => true])->assertSuccessful();

    Process::assertNotRan(fn (PendingProcess $process): bool => in_array('--delete', commandOf($process), true));
});

it('skips the restore when asked', function () {
    Process::fake();

    $this->artisan('app:pull-production', ['--force' => true, '--skip-restore' => true])->assertSuccessful();

    Process::assertNotRan(fn (PendingProcess $process): bool => commandOf($process)[0] === 'mysql');
});

it('stops when the backup on the server fails', function () {
    Process::fake(['ssh *' => Process::result(errorOutput: 'Permission denied', exitCode: 255)]);

    $this->artisan('app:pull-production', ['--force' => true])->assertFailed();

    Process::assertNotRan(fn (PendingProcess $process): bool => commandOf($process)[0] === 'rsync');
});

it('refuses to run in production', function () {
    Process::fake();
    app()->detectEnvironment(fn (): string => 'production');

    $this->artisan('app:pull-production', ['--force' => true])->assertFailed();

    Process::assertNothingRan();
});
