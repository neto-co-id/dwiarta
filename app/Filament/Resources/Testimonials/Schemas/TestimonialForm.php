<?php

namespace App\Filament\Resources\Testimonials\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class TestimonialForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Textarea::make('quote')
                    ->label('Kutipan')
                    ->required()
                    ->rows(4)
                    ->maxLength(1000)
                    ->columnSpanFull(),
                TextInput::make('name')
                    ->label('Nama')
                    ->required()
                    ->maxLength(120),
                TextInput::make('context')
                    ->label('Konteks')
                    ->helperText('Contoh: Wedding · Bali, 2025')
                    ->maxLength(120),
                Select::make('rating')
                    ->label('Rating')
                    ->options([1 => '1 ★', 2 => '2 ★★', 3 => '3 ★★★', 4 => '4 ★★★★', 5 => '5 ★★★★★'])
                    ->default(5)
                    ->required(),
                FileUpload::make('photo_path')
                    ->label('Foto (opsional)')
                    ->image()
                    ->imageEditor()
                    ->disk('public')
                    ->directory('testimonials')
                    ->maxSize(5120),
                TextInput::make('sort_order')
                    ->label('Urutan')
                    ->numeric()
                    ->default(0)
                    ->required(),
                Toggle::make('is_published')
                    ->label('Tampilkan')
                    ->default(true),
            ]);
    }
}
