<?php

use Illuminate\Process\PendingProcess;
use Illuminate\Support\Facades\Process;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    Storage::fake('local');

    config([
        'database.connections.restore_test' => [
            'driver' => 'mysql',
            'host' => '127.0.0.1',
            'port' => '3306',
            'database' => 'thgo_local',
            'username' => 'root',
            'password' => 'secret-value',
        ],
    ]);

    Storage::disk('local')->put('production/thgo-2026-12-07-030000.sql.gz', gzencode('-- dump content', 9));
});

it('loads a gzipped dump into the mysql database', function () {
    Process::fake();

    $this->artisan('app:restore-database', [
        'path' => 'production/thgo-2026-12-07-030000.sql.gz',
        '--connection' => 'restore_test',
        '--force' => true,
    ])->assertSuccessful();

    Process::assertRan(function (PendingProcess $process): bool {
        $command = implode(' ', (array) $process->command);

        return str_starts_with($command, 'mysql ')
            && str_contains($command, 'thgo_local')
            && ! str_contains($command, 'secret-value')
            && ($process->environment['MYSQL_PWD'] ?? null) === 'secret-value'
            && $process->input === '-- dump content';
    });
});

it('creates and loads into the database given in the option', function () {
    Process::fake();

    $this->artisan('app:restore-database', [
        'path' => 'production/thgo-2026-12-07-030000.sql.gz',
        '--connection' => 'restore_test',
        '--database' => 'thgo',
        '--create' => true,
        '--force' => true,
    ])->assertSuccessful();

    Process::assertRan(fn (PendingProcess $process): bool => in_array('--execute=CREATE DATABASE IF NOT EXISTS `thgo` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci', (array) $process->command, true));

    Process::assertRan(fn (PendingProcess $process): bool => end($process->command) === 'thgo'
        && $process->input === '-- dump content');

    Process::assertNotRan(fn (PendingProcess $process): bool => in_array('thgo_local', (array) $process->command, true));
});

it('rejects database names that are not plain identifiers', function () {
    Process::fake();

    $this->artisan('app:restore-database', [
        'path' => 'production/thgo-2026-12-07-030000.sql.gz',
        '--connection' => 'restore_test',
        '--database' => 'thgo`; DROP DATABASE mysql; --',
        '--create' => true,
        '--force' => true,
    ])->assertFailed();

    Process::assertNothingRan();
});

it('refuses to run in production', function () {
    Process::fake();
    app()->detectEnvironment(fn (): string => 'production');

    $this->artisan('app:restore-database', [
        'path' => 'production/thgo-2026-12-07-030000.sql.gz',
        '--connection' => 'restore_test',
        '--force' => true,
    ])->assertFailed();

    Process::assertNothingRan();
});

it('refuses connections that are not mysql', function () {
    Process::fake();

    $this->artisan('app:restore-database', [
        'path' => 'production/thgo-2026-12-07-030000.sql.gz',
        '--connection' => 'sqlite',
        '--force' => true,
    ])->assertFailed();

    Process::assertNothingRan();
});

it('fails when the dump file does not exist', function () {
    Process::fake();

    $this->artisan('app:restore-database', [
        'path' => 'production/missing.sql.gz',
        '--connection' => 'restore_test',
        '--force' => true,
    ])->assertFailed();

    Process::assertNothingRan();
});

it('fails when the mysql client fails', function () {
    Process::fake(['*' => Process::result(errorOutput: 'Unknown database', exitCode: 1)]);

    $this->artisan('app:restore-database', [
        'path' => 'production/thgo-2026-12-07-030000.sql.gz',
        '--connection' => 'restore_test',
        '--force' => true,
    ])->assertFailed();
});

it('stops when the confirmation is declined', function () {
    Process::fake();

    $this->artisan('app:restore-database', [
        'path' => 'production/thgo-2026-12-07-030000.sql.gz',
        '--connection' => 'restore_test',
    ])
        ->expectsConfirmation('Replace every table in database [thgo_local] with this dump?', 'no')
        ->assertFailed();

    Process::assertNothingRan();
});
