<?php

namespace App\Filament\Resources;

use App\Filament\Components\FileUpload;
use App\Filament\Resources\BlockResource\Pages;
use App\Filament\Resources\BlockResource\RelationManagers;
use App\Helpers\Utilities;
use App\Models\Block;
use App\Models\Dropdown;
use Carbon\Carbon;
use Filament\Facades\Filament;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Concerns\Translatable;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Mohamedsabil83\FilamentFormsTinyeditor\Components\TinyEditor;

class BlockResource extends Resource
{
    use Translatable;

    protected static ?string $model = Block::class;

    protected static ?string $navigationIcon = 'clarity-block-solid';

    protected static ?int $navigationSort = 1;

    public static function getNavigationLabel(): string
    {
        return __("Blocks");
    }

    public static function getModelLabel(): string
    {
        return __("Block");
    }

    public static function getPluralLabel(): ?string
    {
        return __("Blocks");
    }

    public static function getPluralModelLabel(): string
    {
        return __("Blocks");
    }

    public static function getNavigationGroup(): ?string
    {
        return __("CMS");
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
                                            FileUpload::make("image.{$locale}")
                                                ->label(__("Image") . "[{$language}]"),

                                            Forms\Components\TextInput::make("title.{$locale}")
                                                ->label(__("Title") . "[{$language}]")
                                                ->maxLength(255)
                                                ->afterStateUpdated(function($set, $get, $record){
                                                    if ($record?->slug)
                                                        return;
                                                    $set('slug', \Str::slug($get('title.' . config('app.locale'))));
                                                })
                                                ->live(true, 100)
                                                ->required(),

                                            Forms\Components\TextInput::make("second_title.{$locale}")
                                                ->label(__("Second Title") . "[{$language}]")
                                                ->maxLength(255),

                                            TinyEditor::make("description.{$locale}")
                                                ->label(__("Description") . "[{$language}]"),

                                            TinyEditor::make("content.{$locale}")
                                                ->label(__("Content") . "[{$language}]")
                                                ->showMenuBar()
                                                ->toolbarSticky(true),
                                        ]);
                                    }

                                    return $tabs;
                                })->columnSpanFull(),
                            Forms\Components\Section::make()->schema([
                                Forms\Components\Repeater::make('features')
                                    ->schema([
                                        Forms\Components\Tabs::make()->tabs(function(){
                                            $tabs = [];
                                            foreach(config('app.locales') as $locale => $language){
                                                $tabs[] = Forms\Components\Tabs\Tab::make($language)->schema([
                                                    FileUpload::make('image')
                                                        ->label(__("Image"))
                                                        ->multiple(false),
                                                    Forms\Components\TextInput::make("title.{$locale}")
                                                        ->label(__("Title") . "[{$language}]"),
                                                    TinyEditor::make("description.{$locale}")
                                                        ->label(__("Description") . "[{$language}]"),
                                                    Forms\Components\TextInput::make("link.{$locale}")
                                                        ->label(__("Link") . "[{$language}]")
                                                        ->maxLength(255)
                                                ]);
                                            }
                                            return $tabs;
                                        })
                                    ])
                                    ->itemLabel(function($component, $state){
                                        if (isset($state['title']))
                                            return $state['title'][config('app.locale')];
                                        return __("Untitled Title");
                                    })
                                    ->collapsed()
                                    ->collapsible()
                                    ->cloneable()
                                    ->minItems(0)
                                    ->defaultItems(0)
                            ]),
                            Forms\Components\Section::make()->schema([
                                Forms\Components\Repeater::make('buttons')
                                    ->schema([
                                        Forms\Components\Tabs::make()->tabs(function(){
                                            $tabs = [];
                                            foreach(config('app.locales') as $locale => $language){
                                                $tabs[] = Forms\Components\Tabs\Tab::make($language)->schema([
                                                    Forms\Components\Grid::make()
                                                    ->schema([
                                                        Forms\Components\TextInput::make("text.{$locale}")
                                                            ->label(__("Text") . "[{$language}]"),
                                                        Forms\Components\TextInput::make("url.{$locale}")
                                                            ->label(__("Url") . "[{$language}]")
                                                    ])
                                                ]);
                                            }
                                            return $tabs;
                                        })
                                    ])
                                    ->itemLabel(function($component, $state){
                                        if (isset($state['text']))
                                            return $state['text'][config('app.locale')];
                                        return __("Untitled Title");
                                    })
                                    ->collapsed()
                                    ->collapsible()
                                    ->cloneable()
                                    ->minItems(0)
                                    ->defaultItems(0)
                            ])
                        ])
                        ->columnSpan(2),
                    Forms\Components\Grid::make(1)->schema([
                        Forms\Components\Section::make()->schema(
                            array_merge(
                                Filament::auth()->user()->can('change_author_block') ? [
                                    Forms\Components\Select::make('author.name')
                                        ->label(__("Author"))
                                        ->relationship('author', 'name')
                                        ->default(Filament::auth()->user()->id)
                                        ->required()
                                        ->native(false)
                                ] : [] , [
                                Forms\Components\TextInput::make('youtube_video_url')
                                    ->label(__("Youtube Video Link"))
                                    ->visible(function (Forms\Get $get){
                                        return in_array($get('data.dropdown_id', true),
                                            [
                                                Dropdown::whereCategory(Dropdown::BLOCK_CATEGORY)
                                                    ->whereSlug('how-it-works-first-section')
                                                    ->first()->id,
                                                Dropdown::whereCategory(Dropdown::BLOCK_CATEGORY)
                                                    ->whereSlug('homepage-third-section')
                                                    ->first()->id
                                            ]
                                        );
                                    })
                                ,
                                Forms\Components\Select::make('dropdown_id')
                                    ->label(__("Category"))
                                    ->required()
                                    ->native(false)
                                    ->searchable()
                                    ->preload()
                                    ->live(true, 100)
                                    ->default(null)
                                    ->relationship('dropdown', 'title->' . app()->getLocale()),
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
            ->query(function(){
                return self::$model::orderBy('published_at', 'desc');
            })
            ->columns([
                Tables\Columns\ImageColumn::make('image')
                    ->toggleable()
                    ->default(asset('/storage/' . "panel-assets/no-image.png"))
                    ->url(function (Block $record){
                        if ($record->media)
                            return asset('/storage/' . $record->media);
                        return asset('/storage/' . "panel-assets/no-image.png") ;
                    })
                    ->circular(),
                Tables\Columns\TextColumn::make('title')
                    ->toggleable()
                    ->label(__("Title"))
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('status')
                    ->toggleable()
                    ->label(__("Status"))
                    ->badge()
                    ->color(function (Block $record){
                        return $record->status == Utilities::PUBLISHED ? "success" : "danger";
                    })
                    ->formatStateUsing(function(Block $record){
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
                Tables\Filters\SelectFilter::make('author')
                    ->label(__("Author"))
                    ->searchable()
                    ->relationship('author', 'name')
                    ->native(false),
                Tables\Filters\SelectFilter::make('status')
                    ->label(__("Status"))
                    ->options(Block::getStatuses())
                    ->searchable()
                    ->native(false),
                Tables\Filters\SelectFilter::make('dropdown_id')
                    ->label(__("Category"))
                    ->native(false)
                    ->searchable()
                    ->preload()
                    ->default(null)
                    ->relationship('dropdown', 'title->' . app()->getLocale()),

            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make()
            ])
            ->poll("30s")
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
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
            'index' => Pages\ListBlocks::route('/'),
            'create' => Pages\CreateBlock::route('/create'),
            'edit' => Pages\EditBlock::route('/{record}/edit'),
        ];
    }
}
