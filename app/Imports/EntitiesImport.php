<?php

namespace App\Imports;

use App\Helpers\Import;
use App\Helpers\Utilities;
use App\Models\City;
use App\Models\Dropdown;
use App\Models\Entity;
use App\Models\MedicalNetworkCategory;
use Filament\Notifications\Notification;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\ToCollection;
use phpDocumentor\Reflection\Types\Self_;

class EntitiesImport implements ToCollection
{
    use Import;
    private array $translatable = ['name', 'location'];
    private array $transforms = [
        'specialization' => 'dropdown_id',
        'city' => 'city_id',
        'category' => 'medical_network_category_id'
    ];

    /**
    * @param Collection $collection
    */
    public function collection(Collection $collection)
    {
        $column_names = self::transform($collection[0]);
        unset($collection[0]);

        DB::transaction(function() use ($column_names, $collection){
            foreach($collection as $item){
                $item = array_combine($column_names, $item->toArray());
                $item = $this->translate($item);
                $item = $this->trim($item);

                $category = MedicalNetworkCategory::active()->find($item['medical_network_category_id']);
                if (!$category)
                    continue;

                $item['image'] = $category->entity_image;
                $item['slug'] = \Str::slug($item['name'][config('app.locale')]);
                try {
                    $model = Entity::create($item);
                }catch (\Exception $e){
                    Notification::make()
                        ->title(__("Can't Save Entity"))
                        ->body(__("Check Entity With Name: ") . $item['name'][app()->getLocale()])
                        ->danger()
                        ->send();
                }
            }
        });
    }
}
