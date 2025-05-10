<?php

namespace App\Exports;

use App\Helpers\BaseExport;

class EntitiesExport extends BaseExport
{
    protected array $exclude = [
        'weight', 'slug', 'status'
    ];
}
