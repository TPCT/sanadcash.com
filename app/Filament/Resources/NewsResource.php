<?php

namespace App\Filament\Resources;

use App\Filament\Components\FileUpload;
use App\Helpers\Utilities;
use App\Models\News;
use Carbon\Carbon;
use Filament\Facades\Filament;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Concerns\Translatable;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Mohamedsabil83\FilamentFormsTinyeditor\Components\TinyEditor;

class NewsResource extends Resource
{
    use Translatable;

    protected static ?string $model = News::class;

    protected static ?string $navigationIcon = 'zondicon-news-paper';

    protected static ?int $navigationSort = 1;

    public static function getNavigationLabel(): string
    {
        return __("Insights And Blogs");
    }

    public static function getModelLabel(): string
    {
        return __("Insights And Blogs Piece");
    }

    public static function getPluralLabel(): ?string
    {
        return __("Insights And Blogs");
    }

    public static function getPluralModelLabel(): string
    {
        return __("Insights And Blogs");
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
                                        FileUpload::make("image")
                                            ->label(__("Image"))
                                            ->multiple(false),

                                        Forms\Components\TextInput::make("title.{$locale}")
                                            ->label(__("Title") . "[{$language}]")
                                            ->maxLength(255)
                                            ->afterStateUpdated(function($state, $set, $get, $record) use ($locale){
                                                $set("seo.title.{$locale}", $state);
                                                if ($record?->slug)
                                                    return;
                                                $set('slug', \Str::slug($get('title.' . config('app.locale'))));
                                            })
                                            ->live(true, 100)
                                            ->required(),
                                        TinyEditor::make("description.{$locale}")
                                            ->label(__("Description") . "[{$language}]")
                                            ->live(true, 100)
                                            ->afterStateUpdated(function($state, $set, $get, $record) use ($locale){
                                                $set("seo.description.{$locale}", Utilities::trimParagraph($state));
                                            }),


                                        TinyEditor::make("content.{$locale}")
                                            ->label(__("Content") . "[{$language}]")
                                            ->showMenuBar()
                                            ->toolbarSticky(true)
                                    ]);
                                }
                                return $tabs;
                            })
                            ->columnSpanFull(),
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
                                Forms\Components\TextInput::make('slug')
                                    ->label(__("Slug"))
                                    ->unique(News::class, 'slug', ignoreRecord: true)
                                    ->required(),
                                Forms\Components\Select::make('news_category')
                                    ->label(__("Category"))
                                    ->default(News::INSIGHTS)
                                    ->required()
                                    ->searchable()
                                    ->preload()
                                    ->options(News::getNewsCategory())
                                    ->native(false),
                                Forms\Components\DatePicker::make('published_at')
                                    ->label(__("Published At"))
                                    ->default(Carbon::today())
                                    ->native(false)
                                    ->required(),
                                Forms\Components\Select::make('status')
                                    ->label(__("Status"))
                                    ->options(News::getStatuses())
                                    ->native(false)
                                    ->default(1)
                            ])
                        ),
                        \App\Filament\Components\Seo::make(config('app.locales'))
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
                    ->default(asset('/storage/panel-assets/no-image.png'))
                    ->circular(),
                Tables\Columns\TextColumn::make('title')
                    ->toggleable()
                    ->label(__("Title"))
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('news_category')
                    ->label(__("Category"))
                    ->toggleable()
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('status')
                    ->toggleable()
                    ->label(__("Status"))
                    ->badge()
                    ->color(function (News $record){
                        return $record->status == Utilities::PUBLISHED ? "success" : "danger";
                    })
                    ->formatStateUsing(function(News $record){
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
                Tables\Filters\SelectFilter::make('news_category')
                    ->label(__("Category"))
                    ->native(false)
                    ->searchable()
                    ->preload()
                    ->options(News::getNewsCategory()),
                Tables\Filters\SelectFilter::make('status')
                    ->label(__("Status"))
                    ->options(News::getStatuses())
                    ->searchable()
                    ->native(false)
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
            'index' => \App\Filament\Resources\NewsResource\Pages\ListNews::route('/'),
            'create' => \App\Filament\Resources\NewsResource\Pages\CreateNews::route('/create'),
            'edit' => \App\Filament\Resources\NewsResource\Pages\EditNews::route('/{record}/edit'),
        ];
    }
}
