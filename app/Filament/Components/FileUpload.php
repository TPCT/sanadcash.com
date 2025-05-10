<?php

namespace App\Filament\Components;

use App\Models\FileExtension;
use Awcodes\Curator\Components\Forms\CuratorPicker;
use Closure;
use Illuminate\Contracts\Support\Arrayable;

class FileUpload extends \Filament\Forms\Components\FileUpload
{
    protected string | Closure | null $optimize = "webp";
    public function getAcceptedFileTypes(): array
    {
        $accepted_filetypes = FileExtension::pluck('extension')->toArray();
        $this->acceptedFileTypes = $accepted_filetypes;
        return parent::getAcceptedFileTypes();
    }

    public function getPanelLayout(): ?string
    {
        return 'full';
    }
}
