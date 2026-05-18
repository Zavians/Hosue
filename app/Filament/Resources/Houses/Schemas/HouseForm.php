<?php

namespace App\Filament\Resources\Houses\Schemas;


use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Str;

class HouseForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Main Information')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('name')
                                    ->required()
                                    ->live()
                                    ->afterStateUpdated(
                                        fn($state, callable $set) =>
                                        $set('slug', Str::slug($state))
                                    ),

                                TextInput::make('slug')
                                    ->required()
                                    ->unique(ignoreRecord: true)
                                    ->readOnly()
                                    ->dehydrated(),
                            ]),

                        Grid::make(2)
                            ->schema([
                                Select::make('residentials_id')
                                    ->relationship('residential', 'name')
                                    ->searchable()
                                    ->preload()
                                    ->optionsLimit(10)
                                    ->createOptionForm([
                                        TextInput::make('name')
                                            ->required()
                                            ->live()
                                            ->afterStateUpdated(function ($state, callable $set) {
                                                $set('slug', Str::slug($state));
                                            }),

                                        TextInput::make('slug')
                                            ->required()
                                            ->unique(ignoreRecord: true)
                                            ->readOnly()
                                            ->dehydrated(),
                                        TextInput::make('city'),
                                        TextInput::make('address'),
                                        Select::make('status')
                                            ->options([
                                                'ready' => 'Ready',
                                                'sold out' => 'Sold Out',
                                                'published' => 'Published',
                                            ])
                                    ])
                                    ->required(),

                                TextInput::make('type'),
                            ]),

                        TextInput::make('price')
                            ->prefix('Rp')
                            ->suffixAction(
                                Action::make('copyCostToPrice')
                                    ->icon(Heroicon::Clipboard)
                            ),
                    ]),

                Section::make('Content & Media')
                    ->schema([
                        RichEditor::make('description')->json()
                            ->columnSpanFull(),

                        TagsInput::make('feature')
                            ->separator(','),

                        FileUpload::make('attachment')
                            ->disk('public')
                            ->directory('houses')
                            ->multiple()
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
