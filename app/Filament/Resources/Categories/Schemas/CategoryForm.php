<?php

namespace App\Filament\Resources\Categories\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Illuminate\Support\Str;

class CategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            Section::make('Category Information')
                ->description('Manage category information.')
                ->schema([

                    TextInput::make('title')
                        ->label('Category Name')
                        ->required()
                        ->maxLength(255)
                        ->live(onBlur: true)
                        ->afterStateUpdated(function (
                            ?string $state,
                            Set $set
                        ) {
                            $set('slug', Str::slug($state ?? ''));
                        }),

                    TextInput::make('slug')
                        ->label('Slug')
                        ->disabled()
                        ->dehydrated()
                        ->required()
                        ->maxLength(255)
                        ->unique(ignoreRecord: true)
                        ->placeholder('Auto generated')
                        ->helperText(
                            'Slug automatically generated from category name.'
                        ),

                ])
                ->columns(2),

            Section::make('Status')
                ->description('Control category visibility.')
                ->schema([

                    Toggle::make('is_active')
                        ->label('Active')
                        ->default(true)
                        ->required(),

                ]),

        ]);
    }
}
