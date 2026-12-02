<?php

namespace App\Filament\Desk;

use App\Filament\Desk\SecureNoteResource\Pages;
use App\Models\SecureNote;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class SecureNoteResource extends Resource
{
    protected static ?string $model = SecureNote::class;

    protected static ?string $navigationIcon = 'heroicon-o-lock-closed';

    protected static ?string $navigationLabel = 'Locked';

    protected static ?string $modelLabel = 'Secure Notes';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('topic')->label('Topic')->required()->maxLength(180),
                Forms\Components\Textarea::make('body')->label('Body')->rows(4)->columnSpanFull(),
                Forms\Components\Toggle::make('locked')->label('Locked'),
                Forms\Components\DatePicker::make('opened_on')->label('Last opened'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('topic')->label('Topic')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('body')->label('Body')->limit(40)->toggleable(),
                Tables\Columns\IconColumn::make('locked')->label('Locked')->boolean(),
                Tables\Columns\TextColumn::make('opened_on')->label('Last opened')->date()->sortable(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListRecords::route('/'),
            'create' => Pages\CreateRecord::route('/create'),
            'edit' => Pages\EditRecord::route('/{record}/edit'),
        ];
    }
}
