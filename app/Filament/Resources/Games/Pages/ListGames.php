<?php

namespace App\Filament\Resources\Games\Pages;

use App\Filament\Resources\Games\GameResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListGames extends ListRecords
{
    protected static string $resource = GameResource::class;
    public function getSubheading(): ?string
    {
        return 'Kelola informasi dan konfigurasi brand.';
    }
    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Tambah Brand')
                ->icon('heroicon-o-plus')
                ->color('primary')
        ];
    }
}
