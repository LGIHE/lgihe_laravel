<?php

namespace App\Filament\Resources\PrincipalProfileResource\Pages;

use App\Filament\Resources\PrincipalProfileResource;
use App\Models\PrincipalProfile;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPrincipalProfile extends ListRecords
{
    protected static string $resource = PrincipalProfileResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Only show the Create button when no record exists yet
            Actions\CreateAction::make()
                ->visible(fn () => PrincipalProfile::count() === 0),
        ];
    }
}
