<?php

namespace App\Filament\Resources\ProcessSteps\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class ProcessStepForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('number')
                    ->label('Nomor')
                    ->helperText('Contoh: 01, 02, 03')
                    ->required()
                    ->maxLength(8),
                TextInput::make('title')
                    ->label('Judul')
                    ->required()
                    ->maxLength(120),
                Textarea::make('description')
                    ->label('Deskripsi')
                    ->required()
                    ->rows(4)
                    ->columnSpanFull(),
                TextInput::make('duration_label')
                    ->label('Durasi')
                    ->helperText('Contoh: 1-3 hari')
                    ->maxLength(64),
                TextInput::make('sort_order')
                    ->label('Urutan')
                    ->numeric()
                    ->default(0)
                    ->required(),
            ]);
    }
}
