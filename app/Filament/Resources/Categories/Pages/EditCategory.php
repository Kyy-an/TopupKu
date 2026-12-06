<?php

namespace App\Filament\Resources\Categories\Pages;

use App\Filament\Resources\Categories\CategoryResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Filament\Actions\Action;

class EditCategory extends EditRecord
{
    protected static string $resource = CategoryResource::class;
    public function getHeading(): string
    {
        return 'Edit Kategori';
    }

    public function getSubheading(): ?string
    {
        return 'Kelola informasi dan konfigurasi kategori.';
    }
    protected function getFormActions(): array
    {
        return [
            $this->getSaveFormAction()
                ->label('Simpan Perubahan'),
    
            Action::make('cancel')
                ->label('Batal')
                ->color('gray')
                ->url(static::getResource()::getUrl('index')),
        ];
    }
    protected function getRedirectUrl(): string
    {
        return GameResource::getUrl('index');
    }
}
