<?php

namespace App\Filament\Pages;

use App\Filament\Components\FileUpload;
use App\Settings\General;
use BezhanSalleh\FilamentShield\Traits\HasPageShield;
use Filament\Forms;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Pages\SettingsPage;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\Arr;
use Nette\Utils\Arrays;

class ManageGeneralSettings extends SettingsPage
{
    use HasPageShield;

    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected static ?string $navigationGroup = "Site Settings";

    public function getTitle(): string|Htmlable
    {
        return __("General Settings");
    }

    public static function getNavigationLabel(): string
    {
        return __("General Settings");
    }



    protected static string $settings = General::class;

    public function form(Form $form): Form
    {
        $tabs = [];
        foreach (config('app.locales') as $locale => $language){
            $tabs[] = Forms\Components\Tabs\Tab::make($language)->schema([
                Forms\Components\Grid::make()
                    ->columns(1)
                    ->schema([
                        Forms\Components\TextInput::make("site_title.{$locale}")
                            ->label(__("Site Title") . "[{$language}]")
                            ->required(),
                        Forms\Components\TextInput::make("site_description.{$locale}")
                            ->label(__("Site Description") . "[{$language}]"),
                        Forms\Components\TextInput::make("site_admin_email")
                            ->label(__("Admin Email"))
                            ->email(),
                        Forms\Components\Select::make("site_country")
                            ->label(__("Country"))
                            ->native(false)
                            ->preload()
                            ->searchable()
                            ->options(Arr::keyBy(\Countries::getList(), function($value){
                                return $value;
                            })),
                        Forms\Components\Select::make("site_timezone")
                            ->label(__("Timezone"))
                            ->native(false)
                            ->preload()
                            ->searchable()
                            ->options(Arr::keyBy(General::getTimezones(), function($value){
                                return $value;
                            }))
                            ->default("Asia/Amman"),
                    ])
            ]);
        }
        return $form
            ->schema([
                Forms\Components\Grid::make()->schema([
                    Forms\Components\Tabs::make()->tabs($tabs)->columnSpan(1),
                    Forms\Components\Section::make()->schema([
                        Forms\Components\Select::make('default_locale')
                            ->default('en')
                            ->native(false)
                            ->options(function(){
                                if (app(General::class)->locales)
                                    return Arr::mapWithKeys(app(General::class)->locales, function ($value){
                                        return [$value['locale'] => $value['language']];
                                    });
                                return [];
                            }),
                        Forms\Components\Repeater::make('locales')
                            ->label(__("Languages"))
                            ->schema([
                                Forms\Components\Grid::make()
                                    ->schema([
                                        FileUpload::make('image')
                                                ->multiple(false)
                                                ->columnSpanFull(),
                                        Forms\Components\TextInput::make('locale')
                                            ->unique(ignoreRecord: true)
                                            ->label(__("Locale"))
                                            ->required(),
                                        TextInput::make('language')
                                            ->label(__("Language"))
                                            ->unique(ignoreRecord: true)
                                            ->required(),
                                    ])
                            ])
                            ->itemLabel(function($state){
                                return $state['language'];
                            })
                            ->collapsed()
                            ->collapsible()
                    ])->columnSpan(1)
                ])
            ]);
    }
}
