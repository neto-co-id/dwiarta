<?php

namespace App\Filament\Resources\Pages\Pages;

use App\Filament\Resources\Pages\PageResource;
use Filament\Resources\Pages\CreateRecord;

class CreatePage extends CreateRecord
{
    protected static string $resource = PageResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Builder data lives at $data['sections']; persisted to relation in afterCreate.
        $this->_pendingSections = $data['sections'] ?? [];
        unset($data['sections']);

        return $data;
    }

    protected function afterCreate(): void
    {
        $this->syncSections($this->_pendingSections ?? []);
    }

    private array $_pendingSections = [];

    private function syncSections(array $sections): void
    {
        $this->record->sections()->delete();

        foreach (array_values($sections) as $i => $section) {
            $this->record->sections()->create([
                'type' => $section['type'] ?? 'rich-text',
                'data' => $section['data'] ?? [],
                'is_visible' => $section['is_visible'] ?? true,
                'sort_order' => $i,
            ]);
        }
    }
}
