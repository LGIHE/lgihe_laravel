<?php

namespace App\Filament\Resources\PrincipalProfileResource\Pages;

use App\Filament\Resources\PrincipalProfileResource;
use Filament\Resources\Pages\CreateRecord;

class CreatePrincipalProfile extends CreateRecord
{
    protected static string $resource = PrincipalProfileResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
