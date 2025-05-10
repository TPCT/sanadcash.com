<?php

namespace App\Filament\Components\AdjacencyList\Actions;

use Filament\Forms\Form;
use Filament\Support\Enums\ActionSize;
use Illuminate\Support\Str;
use App\Filament\Components\AdjacencyList\Component;

class AddChildAction extends Action
{
    public static function getDefaultName(): ?string
    {
        return 'addChild';
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->iconButton()->icon('heroicon-o-plus')->color('gray');

        $this->label(fn (): string => __('filament-adjacency-list::adjacency-list.actions.add-child.label'));

        $this->size(ActionSize::ExtraSmall);

        $this->modalHeading(
            fn (Component $component): ?string => match ($component->hasModal()) {
                true => __('filament-adjacency-list::adjacency-list.actions.add-child.modal.heading'),
                default => null,
            }
        );

        $this->modalSubmitActionLabel(
            fn (Component $component): ?string => match ($component->hasModal()) {
                true => __('filament-adjacency-list::adjacency-list.actions.add-child.modal.actions.create'),
                default => null,
            }
        );

        $this->form(
            function (Component $component, Form $form): ?Form {
                if (! $component->hasModal()) {
                    return null;
                }

                $form = $component->getForm($form);

                if ($model = $component->getRelatedModel()) {
                    $form->model($model);
                }

                return $form;
            }
        );

        $this->action(function (Component $component, array $arguments): void {
            $path = str_replace($component->getStatePath() . '.', '', $arguments['statePath']);
            $path = explode('.' . $component->getChildrenKey() . '.', $path);
            $parentRecord = $component->getRelatedModel() ? $component->getState()[$path[0]] : null;
            unset($path[0]);
            foreach ($path as $part) {
                $parentRecord = $parentRecord[$component->getChildrenKey()][$part];
            }

            if ($parentRecord)
                $parentRecord = $component->getRelatedModel()::find($parentRecord[$component->getRelationship()->getRelated()->getKeyName()]);


            $this->process(function (Component $component, array $arguments, array $data): void {
                $statePath = $component->getRelativeStatePath($arguments['statePath']);
                $uuid = (string) Str::uuid();
                $items = $component->getState();


                data_set($items, ("$statePath." . $component->getChildrenKey() . ".$uuid"), [
                    $component->getLabelKey() => __('filament-adjacency-list::adjacency-list.items.untitled'),
                    $component->getChildrenKey() => [],
                    ...$data,
                ]);

                $component->state($items);
            }, ['parentRecord' => $parentRecord]);
        });

        $this->visible(
            fn (Component $component): bool => $component->isAddable()
        );
    }
}
