<?php

namespace App\Filament\Resources\DemoBookingFormResource\Pages;

use App\Filament\Resources\DemoBookingFormResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditDemoBookingForm extends EditRecord
{
    protected static string $resource = DemoBookingFormResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
