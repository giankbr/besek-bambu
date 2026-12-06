<?php

namespace App\Console\Commands;

use App\Models\ContactMessage;
use App\Rules\NoSpamContent;
use App\Rules\PersonName;
use Illuminate\Console\Command;

class PurgeContactSpamCommand extends Command
{
    protected $signature = 'messages:purge-spam {--force : Delete the matches (without it, only lists them)}';

    protected $description = 'List or delete contact-form messages that match spam patterns';

    public function handle(): int
    {
        $spam = ContactMessage::query()
            ->orderBy('id')
            ->get()
            ->filter(fn (ContactMessage $m) => ! PersonName::looksValid($m->name)
                || NoSpamContent::looksLikeSpam($m->subject, 0)
                || NoSpamContent::looksLikeSpam($m->message));

        foreach ($spam as $message) {
            $this->line("#{$message->id}  {$message->email}  ".mb_strimwidth((string) $message->subject, 0, 70, '…'));
        }

        if (! $this->option('force')) {
            $this->info("{$spam->count()} spam message(s) found. Check the list, then run again with --force to delete them.");

            return self::SUCCESS;
        }

        $deleted = ContactMessage::query()->whereKey($spam->modelKeys())->delete();
        $this->info("Deleted {$deleted} spam message(s).");

        return self::SUCCESS;
    }
}
