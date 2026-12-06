<?php

namespace App\Filament\Resources\Games\Schemas;

use App\Models\Category;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Illuminate\Support\Str;

class GameForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            Section::make('Brand Information')
                ->description('Informasi dasar Brand dan publisher.')
                ->schema([

                    Select::make('category_id')
                        ->label('Category')
                        ->relationship(
                            name: 'category',
                            titleAttribute: 'title',
                            modifyQueryUsing: fn ($query) => $query
                                ->where('is_active', true)
                                ->orderBy('title')
                        )
                        ->searchable()
                        ->preload()
                        ->required()
                        ->native(false)
                        ->placeholder('Select category'),

                    TextInput::make('title')
                        ->label('Brand Name')
                        ->placeholder('Enter brand name')
                        ->required()
                        ->maxLength(255)
                        ->live(onBlur: true)
                        ->afterStateUpdated(function (
                            ?string $state,
                            Set $set
                        ) {
                            $set('slug', Str::slug($state ?? ''));
                        }),

                    TextInput::make('publisher')
                        ->label('Publisher / Vendor')
                        ->required()
                        ->maxLength(255)
                        ->placeholder('Enter publisher name'),

                    TextInput::make('slug')
                        ->label('Slug')
                        ->disabled()
                        ->dehydrated()
                        ->required()
                        ->maxLength(255)
                        ->unique(ignoreRecord: true)
                        ->placeholder('Auto generated')
                        ->helperText('Slug automatically generated from brand name.'),

                ])
                ->columns(2),

            Section::make('Banner Brand')
                ->description('Upload cover and banner brand.')
                ->schema([

                    FileUpload::make('cover')
                        ->label('Cover (4:5)')
                        ->image()
                        ->imageEditor()
                        ->disk('public')
                        ->directory('brand/cover')
                        ->visibility('public')
                        ->maxSize(2048)
                        ->nullable()
                        ->columnSpan(1),

                    FileUpload::make('banner')
                        ->label('Banner (16:9)')
                        ->image()
                        ->imageEditor()
                        ->disk('public')
                        ->directory('brand/banner')
                        ->visibility('public')
                        ->maxSize(5120)
                        ->nullable()
                        ->columnSpan(1),

                ])
                ->columns(2),
            Section::make('Dynamic Input Fields')
                ->description('Atur field yang harus diisi pengguna ketika melakukan top-up.')
                ->schema([
            
                    Repeater::make('input_fields')
                        ->label('Game Input Fields')
                        ->schema([
            
                            TextInput::make('name')
                                ->label('Field Name')
                                ->placeholder('user_id')
                                ->required()
                                ->maxLength(100),
            
                            TextInput::make('label')
                                ->label('Field Label')
                                ->placeholder('User ID')
                                ->required()
                                ->maxLength(100),
            
                            Select::make('type')
                                ->label('Input Type')
                                ->options([
                                    'text' => 'Text',
                                    'number' => 'Number',
                                    'select' => 'Select',
                                ])
                                ->default('text')
                                ->required()
                                ->live(),
            
                            TextInput::make('placeholder')
                                ->label('Placeholder')
                                ->placeholder('Enter your user ID')
                                ->maxLength(255),
            
                            Toggle::make('required')
                                ->label('Required')
                                ->default(true),
            
                            TextInput::make('min')
                                ->label('Minimum Length / Value')
                                ->numeric()
                                ->minValue(0),
            
                            TextInput::make('max')
                                ->label('Maximum Length / Value')
                                ->numeric()
                                ->minValue(0),
            
                            TagsInput::make('options')
                                ->label('Select Options')
                                ->placeholder('Add option')
                                ->visible(fn ($get) => $get('type') === 'select')
                                ->columnSpanFull(),
            
                            Textarea::make('help_text')
                                ->label('Help Text')
                                ->placeholder('Example: Find your user ID in profile.')
                                ->rows(2)
                                ->columnSpanFull(),
            
                        ])
                        ->columns(2)
                        ->defaultItems(0)
                        ->addActionLabel('Add Input Field')
                        ->reorderable()
                        ->collapsible()
                        ->itemNumbers()
                        ->columnSpanFull(),
            
                ])
                ->columns(1),
            Section::make('Status')
                ->description('Control brand visibility.')
                ->schema([

                    Toggle::make('is_active')
                        ->label('Active')
                        ->default(true)
                        ->required(),

                ]),

        ]);
    }
}
