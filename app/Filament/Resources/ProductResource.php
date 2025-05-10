<?php

namespace App\Filament\Resources;

use App\Filament\Components\FileUpload;
use App\Filament\Resources\ProductResource\Pages;
use App\Filament\Resources\ProductResource\RelationManagers;
use App\Helpers\BaseExport;
use App\Helpers\Utilities;
use App\Models\Block;
use App\Models\Product;
use Carbon\Carbon;
use Filament\Facades\Filament;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Mohamedsabil83\FilamentFormsTinyeditor\Components\TinyEditor;
use pxlrbt\FilamentExcel\Actions\Tables\ExportBulkAction;

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;

    protected static ?string $navigationIcon = 'eos-products';

    public static function getNavigationLabel(): string
    {
        return __("Products");
    }

    public static function getModelLabel(): string
    {
        return __("Product");
    }

    public static function getPluralLabel(): ?string
    {
        return __("Products");
    }

    public static function getPluralModelLabel(): string
    {
        return __("Products");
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
                    Forms\Components\Grid::make()
                        ->schema([
                            Forms\Components\Tabs::make()
                                ->tabs(function(){
                                    $tabs = [];
                                    foreach (config('app.locales') as $locale => $language){
                                        $tabs[] = Forms\Components\Tabs\Tab::make($language)->schema([
                                            FileUpload::make("header_image.{$locale}")
                                                ->label(__("Header Image") . "[{$language}]"),

                                            Forms\Components\TextInput::make("header_title.{$locale}")
                                                ->label(__("Header Title") . "[{$language}]")
                                                ->maxLength(255)
                                                ->default(''),

                                            TinyEditor::make("header_description.{$locale}")
                                                ->label(__("Header Description") . "[{$language}]")
                                                ->maxLength(255),
                                        ]);
                                    }
                                    return $tabs;
                                })
                                ->columnSpanFull(),
                            Forms\Components\Tabs::make()
                                ->tabs(function(){
                                    $tabs = [];
                                    foreach (config('app.locales') as $locale => $language){
                                        $tabs[] = Forms\Components\Tabs\Tab::make($language)->schema([
                                            Forms\Components\TextInput::make("title.{$locale}")
                                                ->label(__("Title") . "[{$language}]")
                                                ->maxLength(255)
                                                ->afterStateUpdated(function($set, $get, $record, $state) use ($locale){
                                                    if (!$record?->slug)
                                                        $set('slug', \Str::slug($get('title.' . config('app.locale'))));

                                                    $set('data.header_title.' . $locale, $state, true);
                                                })
                                                ->live(true, 100)
                                                ->required(),

                                            Forms\Components\TextInput::make("second_title.{$locale}")
                                                ->label(__("Second Title") . "[{$language}]")
                                                ->maxLength(255),

                                            TinyEditor::make("description.{$locale}")
                                                ->label(__("Description") . "[{$language}]")
                                        ]);
                                    }
                                    return $tabs;
                                })->columnSpanFull(),
                            Forms\Components\Section::make()->schema([
                                \App\Filament\Components\AdjacencyList\AdjacencyList::make('product_features')
                                    ->form([
                                        FileUpload::make('image')
                                            ->required()
                                            ->multiple(false)
                                        ,
                                        Forms\Components\Tabs::make('')->tabs(function (){
                                            $tabs = [];
                                            foreach (config('app.locales') as $locale => $language){
                                                $tabs[] = Forms\Components\Tabs\Tab::make($language)->schema([
                                                    Forms\Components\TextInput::make("title.{$locale}")
                                                        ->label(__("Title") . "[{$language}]")
                                                        ->required()
                                                        ->default("")
                                                        ->maxLength(255),
                                                    TinyEditor::make("description.{$locale}")
                                                        ->label(__("Description") . "[{$language}]")
                                                        ->required()
                                                ]);
                                            }
                                            return $tabs;
                                        })
                                    ])
                                    ->relationship('features')
                                    ->collapsible()
                                    ->collapsed()
                                    ->orderColumn()
                                    ->labelKey('title')
                                    ->label(__("Features")),
                            ])
                            ->hidden(function ($record){
                                return !$record;
                            })
                    ])
                        ->columnSpan(2),
                    Forms\Components\Grid::make(1)->schema([
                        Forms\Components\Section::make()->schema(
                            array_merge(
                                Filament::auth()->user()->can('change_author_product') ? [
                                    Forms\Components\Select::make('author.name')
                                        ->label(__("Author"))
                                        ->relationship('author', 'name')
                                        ->default(Filament::auth()->user()->id)
                                        ->required()
                                        ->native(false)
                                ] : [] , [
                                    Forms\Components\TextInput::make('slug')
                                        ->label(__("Sug"))
                                        ->unique('products', 'slug', ignoreRecord: true)
                                        ->required(),
                                    Forms\Components\DatePicker::make('published_at')
                                        ->label(__("Published At"))
                                        ->default(Carbon::today())
                                        ->native(false)
                                        ->required(),
                                    Forms\Components\Select::make('status')
                                        ->label(__("Status"))
                                        ->options(Block::getStatuses())
                                        ->native(false)
                                        ->default(1)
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
                Tables\Columns\TextColumn::make('title')
                    ->label(__("Title"))
                    ->searchable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('status')
                    ->toggleable()
                    ->label(__("Status"))
                    ->badge()
                    ->color(function (Product $record){
                        return $record->status == Utilities::PUBLISHED ? "success" : "danger";
                    })
                    ->formatStateUsing(function(Product $record){
                        return $record->status == Utilities::PUBLISHED ? __("Published") : __("Pending");
                    }),
                Tables\Columns\TextColumn::make('published_at')
                    ->toggleable()
                    ->label(__("Publish Time"))
                    ->date(),
                Tables\Columns\TextColumn::make('author.name')
                    ->toggleable()
                    ->label(__("Author"))
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make()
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
            'index' => Pages\ListProducts::route('/'),
            'create' => Pages\CreateProduct::route('/create'),
            'edit' => Pages\EditProduct::route('/{record}/edit'),
        ];
    }
}
