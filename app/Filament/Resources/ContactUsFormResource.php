<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ContactUsFormResource\Pages;
use App\Filament\Resources\ContactUsFormResource\RelationManagers;
use App\Helpers\BaseExport;
use App\Models\ContactUsForm;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use pxlrbt\FilamentExcel\Actions\Tables\ExportBulkAction;

class ContactUsFormResource extends Resource
{
    protected static ?string $model = ContactUsForm::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function getNavigationLabel(): string
    {
        return __("Contact Us Form");
    }

    public static function getModelLabel(): string
    {
        return __("Contact Us Form");
    }

    public static function getPluralLabel(): ?string
    {
        return __("Contact Us Forms");
    }

    public static function getPluralModelLabel(): string
    {
        return __("Contact Us Forms");
    }

    public static function getNavigationGroup(): ?string
    {
        return __("Forms");
    }

    public static function getNavigationBadge(): ?string
    {
        return self::$model::count();
    }
    public static function table(Table $table): Table
    {
        return $table
            ->query(function (){
                return self::$model::orderBy('created_at', 'desc');
            })
            ->columns([
                Tables\Columns\TextColumn::make('first_name')
                    ->formatStateUsing(function($record){
                        return $record->first_name . " " . $record->last_name;
                    })
                    ->toggleable()
                    ->label(__("Name")),
                Tables\Columns\TextColumn::make('company_name')
                    ->toggleable()
                    ->label(__("Company Name")),
                Tables\Columns\TextColumn::make('whereDidYouHeardAboutUs.title')
                    ->toggleable()
                    ->label(__("Where Did you Heard About?")),
                Tables\Columns\TextColumn::make("email")
                    ->toggleable()
                    ->label(__("Email")),
                Tables\Columns\TextColumn::make('mobile')
                    ->toggleable()
                    ->label(__("Mobile")),
                Tables\Columns\TextColumn::make("created_at")
                    ->toggleable()
                    ->since()
            ])
            ->filters([
                Tables\Filters\Filter::make('name')
                    ->form([
                        Forms\Components\TextInput::make('name')
                            ->label(__("Name")),
                        Forms\Components\TextInput::make('email')
                            ->label(__("Email")),
                        Forms\Components\TextInput::make('mobile')
                            ->label(__("Mobile"))
                    ])
                    ->query(function (Builder $query, array $data){
                        $query->when(
                            $data['name'],
                            fn (Builder $builder, $name) => $query
                                ->where('first_name', 'like', '%' . $name . '%')
                                ->orWhere('last_name', 'like', '%' . $name . '%')
                        );
                        $query->when(
                            $data['email'],
                            fn (Builder $builder, $email) => $query->where('email', 'like', '%' . $email . '%'));
                        $query->when(
                            $data['mobile'],
                            fn (Builder $builder, $subject) => $query->where('mobile', 'like', '%' . $subject . '%'));
                    })
            ])
            ->poll('30s')
            ->actions([
                Tables\Actions\DeleteAction::make(),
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
            'index' => Pages\ListContactUsForms::route('/'),
        ];
    }

    public static function canCreate(): bool
    {
        return False;
    }

    public static function canEdit(Model $record): bool
    {
        return False;
    }

    public static function canViewAny(): bool
    {
        return False;
    }
}
