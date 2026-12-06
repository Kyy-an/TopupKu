<?php

namespace App\Filament\Resources\Games\Pages;

use App\Filament\Resources\Games\GameResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Filament\Actions\Action;

class EditGame extends EditRecord
{
    protected static string $resource = GameResource::class;
    public function getHeading(): string
    {
        return 'Edit Brand';
    }

    public function getSubheading(): ?string
    {
        return 'Kelola informasi dan konfigurasi brand.';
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
