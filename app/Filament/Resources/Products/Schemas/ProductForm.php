<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->columnSpanFull()
                    ->columns(2)
                    ->schema([
                        TextInput::make('name')
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn(Set $set, ?string $state) => $set('slug', Str::slug($state)))
                            ->required(),
                        TextInput::make('slug')
                            ->required()
                            ->unique(ignoreRecord: true),
                        Select::make('category_id')
                            ->label('Category')
                            ->relationship('category', 'name')
                            ->searchable()
                            ->preload()
                            ->required(),
                        Select::make('gender')
                            ->options([
                                'men' => 'Men',
                                'women' => 'Women',
                            ])
                            ->required(),
                        TextInput::make('price')
                            ->required()
                            ->numeric()
                            ->minValue(0)
                            ->maxValue(99999999.99)
                            ->prefix('Rs.'),
                        TextInput::make('discount_percentage')
                            ->required()
                            ->integer()
                            ->minValue(0)
                            ->maxValue(100)
                            ->default(0)
                            ->suffix('%'),
                        Toggle::make('best_seller')
                            ->default(false),
                    ]),
                Section::make("Details")
                    ->columnSpanFull()
                    ->schema([
                        RichEditor::make('description')
                            ->required(),
                        RichEditor::make('fabric_details')
                            ->required(),
                        RichEditor::make('specifications')
                            ->required(),
                    ]),
                Section::make("SEO")
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('meta_title')
                            ->maxLength(255)
                            ->default(null),
                        Textarea::make('meta_keywords')
                            ->default(null),
                        Textarea::make('meta_description')
                            ->default(null),
                    ]),
            ]);
    }
}
