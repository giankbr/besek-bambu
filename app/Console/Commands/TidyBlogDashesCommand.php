<?php

namespace App\Console\Commands;

use App\Models\BlogPost;
use Illuminate\Console\Command;

class TidyBlogDashesCommand extends Command
{
    protected $signature = 'blog:tidy-dashes {--dry-run : Preview changes without saving}';

    protected $description = 'Replace em dashes in blog titles, excerpts and meta descriptions (shown in Google results)';

    /** Title-like fields read best with a colon, prose fields with a comma. */
    private const TITLE_FIELDS = ['title', 'title_en', 'meta_title', 'meta_title_en'];

    private const TEXT_FIELDS = ['excerpt', 'excerpt_en', 'meta_description', 'meta_description_en'];

    public function handle(): int
    {
        $dryRun = (bool) $this->option('dry-run');
        $updated = 0;

        BlogPost::query()->orderBy('id')->each(function (BlogPost $post) use ($dryRun, &$updated) {
            $changes = [];

            foreach (array_merge(self::TITLE_FIELDS, self::TEXT_FIELDS) as $field) {
                $value = (string) $post->getAttribute($field);

                if (! str_contains($value, '—')) {
                    continue;
                }

                $separator = in_array($field, self::TITLE_FIELDS, true) ? ': ' : ', ';
                $tidy = preg_replace('/\s*—\s*/u', $separator, $value);
                $tidy = preg_replace('/^[:,]\s*|\s*[:,]\s*$/u', '', (string) $tidy);

                $changes[$field] = $tidy;
                $this->line("#{$post->id} {$field}: {$value}  =>  {$tidy}");
            }

            if ($changes === [] || $dryRun) {
                return;
            }

            $post->forceFill($changes)->save();
            $updated++;
        });

        $this->info($dryRun ? 'Dry run complete.' : "Updated {$updated} post(s).");

        return self::SUCCESS;
    }
}
