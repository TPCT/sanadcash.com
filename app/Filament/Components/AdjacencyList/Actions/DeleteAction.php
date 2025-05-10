<?php

namespace App\Filament\Components\AdjacencyList\Actions;

use Filament\Support\Enums\ActionSize;
use App\Filament\Components\AdjacencyList\Component;

class DeleteAction extends Action
{
    public static function getDefaultName(): ?string
    {
        return 'delete';
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->iconButton()->icon('heroicon-o-trash')->color('danger');

        $this->label(fn (): string => __('filament-adjacency-list::adjacency-list.actions.delete.label'));

        $this->size(ActionSize::ExtraSmall);

        $this->modalIcon('heroicon-o-trash');

        $this->modalHeading(fn (): string => __('filament-adjacency-list::adjacency-list.actions.delete.modal.heading'));

        $this->modalSubmitActionLabel(fn (): string => __('filament-adjacency-list::adjacency-list.actions.delete.modal.actions.confirm'));

        $this->action(function (Component $component, array $arguments): void {
            $path = str_replace($component->getStatePath() . '.', '', $arguments['statePath']);
            $path = explode('.' . $component->getChildrenKey() . '.', $path);
            $record = $component->getRelatedModel() ? $component->getState()[$path[0]] : null;
            unset($path[0]);
            foreach ($path as $part) {
                $record = $record[$component->getChildrenKey()][$part];
            }

            if ($record)
                $record = $component->getRelatedModel()::find($record[$component->getRelationship()->getRelated()->getKeyName()]);

            $this->process(function (Component $component, array $arguments): void {
                $statePath = $component->getRelativeStatePath($arguments['statePath']);
                $items = $component->getState();

                data_forget($items, $statePath);

                $component->state($items);
            }, ['record' => $record]);
        });

        $this->visible(
            fn (Component $component): bool => $component->isDeletable()
        );
    }
}
