<?php

namespace App\Console\Commands;

use App\Support\ResponsiveImage;
use Illuminate\Console\Command;
use Symfony\Component\Finder\Finder;

class GenerateResponsiveImages extends Command
{
    protected $signature = 'images:responsive {--force : Rebuild copies that already exist}';

    protected $description = 'Create smaller WebP copies (400/800/1200px) of uploaded images for faster pages';

    public function handle(): int
    {
        if (! function_exists('imagewebp')) {
            $this->error('PHP GD with WebP support is required (ext-gd).');

            return self::FAILURE;
        }

        $root = storage_path('app/public');
        if (! is_dir($root)) {
            $this->warn('No public storage folder yet.');

            return self::SUCCESS;
        }

        $finder = (new Finder)->files()->in($root)
            ->exclude(['_resized', 'livewire-tmp'])
            ->name('/\.(jpe?g|png|webp|gif)$/i');

        $files = 0;
        $written = 0;
        foreach ($finder as $file) {
            $files++;
            $written += ResponsiveImage::generate($file->getRelativePathname(), (bool) $this->option('force'));
        }

        $this->info("Checked {$files} images, wrote {$written} WebP copies.");

        return self::SUCCESS;
    }
}
