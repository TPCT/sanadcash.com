<?php

namespace App\Filament\Resources\DemoBookingFormResource\Pages;

use App\Filament\Resources\DemoBookingFormResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateDemoBookingForm extends CreateRecord
{
    protected static string $resource = DemoBookingFormResource::class;
}
