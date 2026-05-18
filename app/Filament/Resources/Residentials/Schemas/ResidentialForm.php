<?php

namespace App\Filament\Resources\Residentials\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class ResidentialForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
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

            ]);
    }
}
