<?php

namespace App\Console\Commands;

use App\Models\Page;
use Illuminate\Console\Command;

class PrunePreviewTokens extends Command
{
    protected $signature = 'pages:prune-preview-tokens';

    protected $description = 'Clear expired preview tokens from pages table';

    public function handle(): int
    {
        $count = Page::query()
            ->whereNotNull('preview_token')
            ->where(function ($q) {
                $q->whereNull('preview_token_expires_at')
                  ->orWhere('preview_token_expires_at', '<=', now());
            })
            ->update([
                'preview_token' => null,
                'preview_token_expires_at' => null,
            ]);

        $this->info("Pruned preview tokens on {$count} pages.");

        return self::SUCCESS;
    }
}
