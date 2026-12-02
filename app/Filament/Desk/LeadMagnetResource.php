<?php

namespace App\Filament\Desk;

use App\Filament\Desk\LeadMagnetResource\Pages;
use App\Models\LeadMagnet;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class LeadMagnetResource extends Resource
{
    protected static ?string $model = LeadMagnet::class;

    protected static ?string $navigationIcon = 'heroicon-o-gift';

    protected static ?string $navigationLabel = 'Magnets';

    protected static ?string $modelLabel = 'Lead Magnet Tracker';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('name')->label('Magnet')->required()->maxLength(180),
                Forms\Components\TextInput::make('downloads')->label('Downloads')->numeric(),
                Forms\Components\TextInput::make('feeds')->label('Feeds list')->required()->maxLength(180),
                Forms\Components\Toggle::make('live')->label('Live'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')->label('Magnet')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('downloads')->label('Downloads')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('feeds')->label('Feeds list')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('live')->label('Live')->boolean(),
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
