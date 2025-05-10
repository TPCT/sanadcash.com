<?php

namespace App\Filament\Components\AdjacencyList\Actions;

use Filament\Forms\Form;
use Filament\Support\Enums\ActionSize;
use App\Filament\Components\AdjacencyList\Component;

class EditAction extends Action
{
    public static function getDefaultName(): ?string
    {
        return 'edit';
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->label(fn (): string => __('filament-adjacency-list::adjacency-list.actions.edit.label'));

        $this->iconButton()->icon('heroicon-o-pencil-square')->color('gray');

        $this->size(ActionSize::ExtraSmall);

        $this->modalHeading(fn (): string => __('filament-adjacency-list::adjacency-list.actions.edit.modal.heading'));

        $this->modalSubmitActionLabel(fn (): string => __('filament-adjacency-list::adjacency-list.actions.edit.modal.actions.save'));

        $this->form(
            function (Component $component, Form $form, array $arguments): Form {
                $form = $component
                    ->getForm($form)
                    ->statePath($arguments['statePath']);

                if ($component->getRelatedModel()) {
                    $form->model($component->getCachedExistingRecords()->get($arguments['cachedRecordKey']));
                }

                return $form;
            }
        );

        $this->fillForm(
            function (Component $component, array $arguments): array {
                return data_get($component->getState(), $component->getRelativeStatePath($arguments['statePath']), []);
            }
        );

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

            $this->process(function (Component $component, array $arguments, array $data): void {
                $statePath = $component->getRelativeStatePath($arguments['statePath']);
                $state = $component->getState();

                $item = array_merge(data_get($state, $statePath), $data);

                data_set($state, $statePath, $item);

                $component->state($state);

            }, ['record' => $record]);
        });

        $this->visible(
            function (Component $component): bool {
                return $component->isEditable();
            }
        );
    }
}
