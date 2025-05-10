<?php

namespace App\Filament\Components\AdjacencyList\Actions;

use Filament\Support\Enums\ActionSize;
use App\Filament\Components\AdjacencyList\Component;

class ReorderAction extends Action
{
    public static function getDefaultName(): ?string
    {
        return 'reorder';
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->iconButton()->icon('heroicon-o-arrows-up-down')->color('gray');

        $this->label(fn (): string => __('filament-adjacency-list::adjacency-list.actions.reorder.label'));

        $this->livewireClickHandlerEnabled(false);

        $this->size(ActionSize::ExtraSmall);

        $this->visible(
            fn (Component $component): bool => $component->isReorderable()
        );
    }
}
