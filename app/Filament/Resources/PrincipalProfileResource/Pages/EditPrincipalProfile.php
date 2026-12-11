<?php

namespace App\Filament\Resources\PrincipalProfileResource\Pages;

use App\Filament\Resources\PrincipalProfileResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPrincipalProfile extends EditRecord
{
    protected static string $resource = PrincipalProfileResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data['updated_by'] = auth()->id();

        return $data;
    }
}
