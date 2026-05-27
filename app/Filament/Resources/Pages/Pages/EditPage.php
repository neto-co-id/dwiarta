<?php

namespace App\Filament\Resources\Pages\Pages;

use App\Filament\Resources\Pages\PageResource;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Str;

class EditPage extends EditRecord
{
    protected static string $resource = PageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('preview')
                ->label('Bagikan Preview')
                ->icon('heroicon-o-eye')
                ->color('gray')
                ->action(function () {
                    $this->record->update([
                        'preview_token' => Str::random(40),
                        'preview_token_expires_at' => now()->addDay(),
                    ]);

                    $url = url('/' . $this->record->slug . '?preview=' . $this->record->preview_token);

                    Notification::make()
                        ->title('Preview link aktif 24 jam')
                        ->body($url)
                        ->success()
                        ->persistent()
                        ->send();
                }),

            DeleteAction::make()
                ->visible(fn () => ! $this->record->is_system),
        ];
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $data['sections'] = $this->record->sections()
            ->orderBy('sort_order')
            ->get()
            ->map(fn ($s) => [
                'type' => $s->type,
                'data' => $s->data ?? [],
                'is_visible' => (bool) $s->is_visible,
            ])
            ->all();

        return $data;
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $this->_pendingSections = $data['sections'] ?? [];
        unset($data['sections']);

        return $data;
    }

    protected function afterSave(): void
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
