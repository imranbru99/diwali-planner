<?php

namespace App\Filament\Desk;

use App\Filament\Desk\DiwaliPlanResource\Pages;
use App\Models\DiwaliPlan;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class DiwaliPlanResource extends Resource
{
    protected static ?string $model = DiwaliPlan::class;

    protected static ?string $navigationIcon = 'heroicon-o-sparkles';

    protected static ?string $navigationLabel = 'Diwali';

    protected static ?string $modelLabel = 'Diwali Planner';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('house_name')->label('House')->required()->maxLength(180),
                Forms\Components\DateTimePicker::make('puja_on')->label('Lakshmi puja'),
                Forms\Components\TextInput::make('lamp_count')->label('Lamps')->numeric(),
                Forms\Components\TextInput::make('guests')->label('Guests')->required()->maxLength(180),
                Forms\Components\Toggle::make('rangoli')->label('Rangoli done'),
                Forms\Components\TextInput::make('sweets')->label('Sweets')->required()->maxLength(180),
                Forms\Components\Textarea::make('note')->label('Note')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('house_name')->label('House')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('puja_on')->label('Lakshmi puja')->date()->sortable(),
                Tables\Columns\TextColumn::make('lamp_count')->label('Lamps')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('guests')->label('Guests')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('rangoli')->label('Rangoli done')->boolean(),
                Tables\Columns\TextColumn::make('sweets')->label('Sweets')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('note')->label('Note')->limit(40)->toggleable(),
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
