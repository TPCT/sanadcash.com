<?php

namespace App\Filament\Resources\DemoBookingFormResource\Pages;

use App\Filament\Resources\DemoBookingFormResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListDemoBookingForms extends ListRecords
{
    protected static string $resource = DemoBookingFormResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
