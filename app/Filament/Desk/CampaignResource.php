<?php

namespace App\Filament\Desk;

use App\Filament\Desk\CampaignResource\Pages;
use App\Models\Campaign;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class CampaignResource extends Resource
{
    protected static ?string $model = Campaign::class;

    protected static ?string $navigationIcon = 'heroicon-o-megaphone';

    protected static ?string $navigationLabel = 'Campaigns';

    protected static ?string $modelLabel = 'Campaign Tracker';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('name')->label('Campaign')->required()->maxLength(180),
                Forms\Components\TextInput::make('channel')->label('Channel')->required()->maxLength(180),
                Forms\Components\TextInput::make('spend')->label('Spend')->numeric(),
                Forms\Components\TextInput::make('result')->label('Result')->required()->maxLength(180),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')->label('Campaign')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('channel')->label('Channel')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('spend')->label('Spend')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('result')->label('Result')->searchable()->sortable(),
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
