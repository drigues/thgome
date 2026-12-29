<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Process;

class ExportCv extends Command
{
    /**
     * @var array<string, string>
     */
    private const FILES = [
        '/cv' => 'Thiago-Rodrigues-CV.pdf',
        '/cv-pt' => 'Thiago-Rodrigues-CV-PT.pdf',
    ];

    /**
     * @var string
     */
    protected $signature = 'app:export-cv
        {--url=http://localhost:8000 : Base URL of the running site}
        {--chrome=/Applications/Google Chrome.app/Contents/MacOS/Google Chrome : Path to the Chrome binary}';

    /**
     * @var string
     */
    protected $description = 'Export the English and Portuguese CV pages to the PDFs served by the site (run locally, then commit)';

    public function handle(): int
    {
        foreach (self::FILES as $path => $file) {
            $result = Process::timeout(60)->run([
                $this->option('chrome'),
                '--headless',
                '--disable-gpu',
                '--no-pdf-header-footer',
                '--virtual-time-budget=5000',
                '--print-to-pdf='.public_path("files/{$file}"),
                rtrim((string) $this->option('url'), '/').$path,
            ]);

            if ($result->failed()) {
                $this->error("Could not export {$path}: ".trim($result->errorOutput()));

                return self::FAILURE;
            }

            $this->info("{$path} exported to public/files/{$file}");
        }

        return self::SUCCESS;
    }
}
