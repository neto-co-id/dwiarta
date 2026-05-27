<?php

namespace App\Observers;

use App\Models\Page;

class PageObserver
{
    public function saving(Page $page): void
    {
        if ($page->isDirty('status') && $page->status === 'published' && ! $page->published_at) {
            $page->published_at = now();
        }
    }
}
