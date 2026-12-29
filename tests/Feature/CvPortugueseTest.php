<?php

use Illuminate\Process\PendingProcess;
use Illuminate\Support\Facades\Process;

it('presents the CV in European Portuguese', function () {
    $this->get('/cv-pt')
        ->assertSuccessful()
        ->assertSee('<html lang="pt-PT">', false)
        ->assertSee('<title>CV Thiago Rodrigues — Software Designer, Product Engineer</title>', false)
        ->assertSee('<meta name="robots" content="noindex, nofollow">', false)
        ->assertSee('Software Designer e Product Engineer com mais de 10 anos')
        ->assertSeeInOrder(['Perfil', 'Competências', 'Experiência profissional', 'Formação', 'Línguas'])
        ->assertDontSee('Work Experience')
        ->assertDontSee('Present<', false);
});

it('keeps the same jobs in the same order in both languages', function (string $path) {
    $this->get($path)->assertSeeInOrder([
        'Thr33 Labs', 'Mindera', 'McKesson', 'BladeInsight', 'MindTools', 'Montepascual', 'Progress Systems',
        'CENFIM', 'IADE', 'College of Computing Technology',
    ]);
})->with(['english' => '/cv', 'portuguese' => '/cv-pt']);

it('downloads the Portuguese PDF from the Portuguese CV', function () {
    $this->get('/cv-pt')
        ->assertSee('href="'.asset('files/Thiago-Rodrigues-CV-PT.pdf').'" download', false);
});

it('downloads the English PDF from the about page without offering the Portuguese one', function () {
    $this->get('/about')
        ->assertSee('href="'.asset('files/Thiago-Rodrigues-CV.pdf').'" download', false)
        ->assertDontSee('CV-PT')
        ->assertDontSee('cv-pt');
});

it('ships both PDFs with the site', function (string $file) {
    expect(file_get_contents(public_path("files/{$file}"), length: 5))->toBe('%PDF-');
})->with(['Thiago-Rodrigues-CV.pdf', 'Thiago-Rodrigues-CV-PT.pdf']);

it('keeps each PDF on one page', function (string $file) {
    $pdf = file_get_contents(public_path("files/{$file}"));

    expect(preg_match_all('/\/Type\s*\/Page\b/', $pdf))->toBe(1);
})->with(['Thiago-Rodrigues-CV.pdf', 'Thiago-Rodrigues-CV-PT.pdf']);

it('exports both CV pages to PDF with Chrome', function () {
    Process::fake();

    $this->artisan('app:export-cv', ['--url' => 'http://localhost:8000'])->assertSuccessful();

    foreach (['/cv' => 'Thiago-Rodrigues-CV.pdf', '/cv-pt' => 'Thiago-Rodrigues-CV-PT.pdf'] as $path => $file) {
        Process::assertRan(fn (PendingProcess $process): bool => in_array("http://localhost:8000{$path}", (array) $process->command, true)
            && in_array('--print-to-pdf='.public_path("files/{$file}"), (array) $process->command, true));
    }
});

it('reports when Chrome cannot export the CV', function () {
    Process::fake(['*' => Process::result(errorOutput: 'no chrome', exitCode: 1)]);

    $this->artisan('app:export-cv', ['--url' => 'http://localhost:8000'])->assertFailed();
});
