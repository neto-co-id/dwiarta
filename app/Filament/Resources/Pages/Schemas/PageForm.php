<?php

namespace App\Filament\Resources\Pages\Schemas;

use App\Filament\Resources\Pages\Blocks;
use Filament\Forms\Components\Builder;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class PageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make('Halaman')
                    ->tabs([
                        Tab::make('Konten')
                            ->icon('heroicon-o-document-text')
                            ->schema([
                                TextInput::make('title')
                                    ->label('Judul')
                                    ->required()
                                    ->maxLength(255)
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(function ($state, $set, Get $get, $context) {
                                        if ($context === 'create' && empty($get('slug'))) {
                                            $set('slug', \Illuminate\Support\Str::slug((string) $state));
                                        }
                                    })
                                    ->columnSpanFull(),

                                Builder::make('sections')
                                    ->label('Sections')
                                    ->blocks(Blocks::all())
                                    ->blockNumbers(false)
                                    ->collapsible()
                                    ->collapsed()
                                    ->columnSpanFull(),
                            ]),

                        Tab::make('SEO & Meta')
                            ->icon('heroicon-o-magnifying-glass')
                            ->schema([
                                Textarea::make('meta_description')
                                    ->label('Meta description')
                                    ->rows(3)
                                    ->maxLength(500)
                                    ->columnSpanFull(),
                                Textarea::make('meta_keywords')
                                    ->label('Meta keywords')
                                    ->rows(2)
                                    ->columnSpanFull(),
                            ]),

                        Tab::make('Pengaturan')
                            ->icon('heroicon-o-cog-6-tooth')
                            ->schema([
                                TextInput::make('slug')
                                    ->label('Slug')
                                    ->required()
                                    ->maxLength(255)
                                    ->disabled(fn ($record) => $record?->is_system)
                                    ->dehydrated()
                                    ->helperText(fn ($record) => $record?->is_system ? 'Slug halaman sistem tidak dapat diubah.' : 'Hanya huruf kecil, angka, dan tanda hubung. Akan menjadi URL.')
                                    ->columnSpanFull(),
                                TextInput::make('route_name')
                                    ->label('Route name')
                                    ->disabled()
                                    ->dehydrated(false)
                                    ->visible(fn ($record) => $record?->is_system)
                                    ->columnSpanFull(),
                                Select::make('status')
                                    ->label('Status')
                                    ->options(['draft' => 'Draft', 'published' => 'Published'])
                                    ->default('draft')
                                    ->required(),
                            ]),
                    ])
                    ->columnSpanFull(),
            ]);
    }
}
