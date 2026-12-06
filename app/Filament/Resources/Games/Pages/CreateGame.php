<?php

namespace App\Filament\Resources\Games\Pages;

use App\Filament\Resources\Games\GameResource;
use Filament\Resources\Pages\CreateRecord;

class CreateGame extends CreateRecord
{
    protected static string $resource = GameResource::class;
    public function getHeading(): string
    {
        return 'Tambah Brand';
    }
    public function getSubheading(): ?string
    {
        return 'Kelola informasi dan konfigurasi brand.';
    }
    protected function getRedirectUrl(): string
    {
        return GameResource::getUrl('index');
    }
}
