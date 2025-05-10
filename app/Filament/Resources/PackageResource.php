<?php

namespace App\Filament\Resources;

use App\Filament\Components\FileUpload;
use App\Filament\Resources\PackageResource\Pages;
use App\Filament\Resources\PackageResource\RelationManagers;
use App\Helpers\BaseExport;
use App\Helpers\Utilities;
use App\Models\Dropdown;
use App\Models\News;
use App\Models\Package;
use Carbon\Carbon;
use Filament\Facades\Filament;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Concerns\Translatable;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Mohamedsabil83\FilamentFormsTinyeditor\Components\TinyEditor;
use pxlrbt\FilamentExcel\Actions\Tables\ExportBulkAction;

class PackageResource extends Resource
{
    use Translatable;

    protected static ?string $model = Package::class;

    protected static ?string $navigationIcon = 'eos-packages';

    protected static ?int $navigationSort = 1;

    public static function getNavigationLabel(): string
    {
        return __("Packages");
    }

    public static function getModelLabel(): string
    {
        return __("Package");
    }

    public static function getPluralLabel(): ?string
    {
        return __("Packages");
    }

    public static function getPluralModelLabel(): string
    {
        return __("Packages");
    }

    public static function getNavigationGroup(): ?string
    {
        return __("Custom Modules");
    }

    public static function getNavigationBadge(): ?string
    {
        return self::$model::count();
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Grid::make(3)->schema([
                    Forms\Components\Grid::make()->schema([
                        Forms\Components\Tabs::make()
                            ->tabs(function(){
                                $tabs = [];
                                foreach (config('app.locales') as $locale => $language){
                                    $tabs[] = Forms\Components\Tabs\Tab::make($language)->schema([
                                        Forms\Components\TextInput::make("name.{$locale}")
                                            ->label(__("name") . "[{$language}]")
                                            ->maxLength(255)
                                            ->required(),

                                        Forms\Components\TextInput::make("offer_title.{$locale}")
                                            ->label(__("Offer Title") . "[{$language}]")
                                            ->maxLength(255)
                                            ->default(null),
                                    ]);
                                }
                                return $tabs;
                            })
                            ->columnSpanFull(),
                            Forms\Components\Section::make()->schema([
                                Forms\Components\Tabs::make()->tabs(function(){
                                    $tabs = [];
                                    foreach(config('app.locales') as $locale => $language){
                                        $tabs[] = Forms\Components\Tabs\Tab::make($language)->schema(function() use ($locale) {
                                            $components = [];

                                            foreach (Dropdown::whereCategory(Dropdown::PACKAGE_FEATURE)->active()->get() as $feature){
                                                $components[] = Forms\Components\Grid::make(3)->schema([
                                                    Forms\Components\TextInput::make("features.{$feature->slug}.{$locale}")
                                                        ->label($feature->title . "[{$locale}]"),
                                                    Forms\Components\Checkbox::make("features.{$feature->slug}.checkbox")
                                                        ->label(__("Check Icon")),
                                                    Forms\Components\Checkbox::make("features.{$feature->slug}.coming-soon")
                                                        ->label(__( "Coming Soon")),
                                                ]);
                                            }

                                            return $components;
                                        });
                                    }
                                    return $tabs;
                                })
                            ]),
                    ])->columnSpan(2),
                    Forms\Components\Grid::make(1)->schema([
                        Forms\Components\Section::make()->schema(
                            array_merge(
                                Filament::auth()->user()->can('change_author_news') ? [
                                    Forms\Components\Select::make('author.name')
                                        ->label(__("Author"))
                                        ->relationship('author', 'name')
                                        ->default(Filament::auth()->user()->id)
                                        ->required()
                                        ->native(false)
                                ] : [] , [
                                    Forms\Components\Select::make('dropdown_id')
                                        ->label(__("Category"))
                                        ->native(false)
                                        ->searchable()
                                        ->preload()
                                        ->relationship('dropdown', 'title->' . app()->getLocale())
                                        ->required(),
                                    Forms\Components\TextInput::make('minimum_users')
                                        ->label(__("Minimum Users"))
                                        ->numeric()
                                        ->required()
                                        ->default(0),
                                    Forms\Components\DatePicker::make('published_at')
                                        ->label(__("Published At"))
                                        ->default(Carbon::today())
                                        ->native(false)
                                        ->required(),
                                    Forms\Components\Select::make('status')
                                        ->label(__("Status"))
                                        ->options(Package::getStatuses())
                                        ->native(false)
                                        ->default(1),
                                    Forms\Components\Select::make('weight')
                                        ->default(self::$model::count())
                                        ->label(__("Weight"))
                                        ->options(range(0, self::$model::count()))
                                        ->native(false)
                            ])
                        )
                    ])->columnSpan(1),

                ])
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->toggleable()
                    ->searchable()
                    ->label(__("Name")),
                Tables\Columns\TextColumn::make('minimum_users')
                    ->formatStateUsing(function ($state){
                        return "{$state} " . __("Users");
                    })
                    ->toggleable()
                    ->searchable()
                    ->label(__("Minimum Users")),
                Tables\Columns\TextColumn::make('dropdown.title')
                    ->toggleable()
                    ->searchable()
                    ->label(__("Category")),
                Tables\Columns\TextColumn::make('published_at')
                    ->toggleable()
                    ->label(__("Publish Time"))
                    ->date(),
                Tables\Columns\TextColumn::make('author.name')
                    ->toggleable()
                    ->label(__("Author"))
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('dropdown')
                    ->native(false)
                    ->searchable()
                    ->preload()
                    ->relationship('dropdown', 'title->' . app()->getLocale()),
            ])
            ->poll("30")
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    ExportBulkAction::make()->exports([
                        BaseExport::make()->fromModel()
                    ]),
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPackages::route('/'),
            'create' => Pages\CreatePackage::route('/create'),
            'edit' => Pages\EditPackage::route('/{record}/edit'),
        ];
    }
}
