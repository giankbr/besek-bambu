<?php

namespace App\Console\Commands;

use App\Models\NewsletterSubscriber;
use App\Rules\PersonName;
use Illuminate\Console\Command;

class PurgeNewsletterSpamCommand extends Command
{
    protected $signature = 'newsletter:purge-spam {--force : Delete the matches (without it, only lists them)}';

    protected $description = 'List or delete newsletter subscribers whose name is a link or message instead of a person\'s name';

    public function handle(): int
    {
        $spam = NewsletterSubscriber::query()
            ->orderBy('id')
            ->get()
            ->reject(fn (NewsletterSubscriber $s) => PersonName::looksValid($s->name));

        foreach ($spam as $subscriber) {
            $this->line("#{$subscriber->id}  {$subscriber->email}  {$subscriber->name}");
        }

        if (! $this->option('force')) {
            $this->info("{$spam->count()} spam subscriber(s) found. Run again with --force to delete them.");

            return self::SUCCESS;
        }

        $deleted = NewsletterSubscriber::query()->whereKey($spam->modelKeys())->delete();
        $this->info("Deleted {$deleted} spam subscriber(s).");

        return self::SUCCESS;
    }
}
