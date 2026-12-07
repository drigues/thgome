<?php

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Process\PendingProcess;
use Illuminate\Support\Facades\Process;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    Storage::fake('local');

    config([
        'database.connections.backup_test' => [
            'driver' => 'mysql',
            'host' => '127.0.0.1',
            'port' => '3306',
            'database' => 'thgo_test',
            'username' => 'thgo_user',
            'password' => 'secret-value',
        ],
    ]);
});

it('dumps the mysql database into a gzipped file', function () {
    Process::fake(['*' => Process::result('-- dump content')]);

    $this->artisan('app:backup-database', ['--connection' => 'backup_test'])
        ->assertSuccessful();

    Process::assertRan(function (PendingProcess $process): bool {
        $command = implode(' ', (array) $process->command);

        return str_contains($command, 'mysqldump')
            && str_contains($command, 'thgo_test')
            && ! str_contains($command, 'secret-value')
            && ($process->environment['MYSQL_PWD'] ?? null) === 'secret-value';
    });

    $files = Storage::disk('local')->files('backups');

    expect($files)->toHaveCount(1)
        ->and($files[0])->toEndWith('.sql.gz')
        ->and(trim(gzdecode(Storage::disk('local')->get($files[0]))))->toBe('-- dump content');
});

it('keeps only the 14 most recent backups', function () {
    Process::fake(['*' => Process::result('-- dump content')]);

    foreach (range(1, 15) as $day) {
        Storage::disk('local')->put(sprintf('backups/thgo-2026-01-%02d-030000.sql.gz', $day), 'old');
    }

    $this->artisan('app:backup-database', ['--connection' => 'backup_test'])
        ->assertSuccessful();

    $files = Storage::disk('local')->files('backups');

    expect($files)->toHaveCount(14)
        ->and($files)->not->toContain('backups/thgo-2026-01-01-030000.sql.gz')
        ->and($files)->not->toContain('backups/thgo-2026-01-02-030000.sql.gz');
});

it('fails without writing a file when mysqldump fails', function () {
    Process::fake(['*' => Process::result(output: '', errorOutput: 'access denied', exitCode: 2)]);

    $this->artisan('app:backup-database', ['--connection' => 'backup_test'])
        ->assertFailed();

    expect(Storage::disk('local')->files('backups'))->toBeEmpty();
});

it('refuses connections that are not mysql', function () {
    Process::fake();

    $this->artisan('app:backup-database', ['--connection' => 'sqlite'])
        ->assertFailed();

    Process::assertNothingRan();
});

it('is scheduled to run daily', function () {
    $events = collect(app(Schedule::class)->events())
        ->filter(fn ($event): bool => str_contains((string) $event->command, 'app:backup-database'));

    expect($events)->toHaveCount(1)
        ->and($events->first()->expression)->toBe('0 3 * * *');
});
