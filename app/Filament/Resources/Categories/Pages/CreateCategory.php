<?php

namespace App\Filament\Resources\Categories\Pages;

use App\Filament\Resources\Categories\CategoryResource;
use Filament\Resources\Pages\CreateRecord;

class CreateCategory extends CreateRecord
{
    protected static string $resource = CategoryResource::class;
    public function getHeading(): string
    {
        return 'Tambah Kategori';
    }
    public function getSubheading(): ?string
    {
        return 'Kelola informasi dan konfigurasi kategori.';
    }
    protected function getRedirectUrl(): string
    {
        return CategoryResource::getUrl('index');
    }
}
