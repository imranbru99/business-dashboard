<?php

namespace App\Filament\Desk;

use App\Filament\Desk\BizPulseResource\Pages;
use App\Models\BizPulse;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class BizPulseResource extends Resource
{
    protected static ?string $model = BizPulse::class;

    protected static ?string $navigationIcon = 'heroicon-o-presentation-chart-line';

    protected static ?string $navigationLabel = 'Business';

    protected static ?string $modelLabel = 'Business Dashboard';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\DatePicker::make('week_of')->label('Week'),
                Forms\Components\TextInput::make('revenue')->label('Revenue')->numeric(),
                Forms\Components\TextInput::make('costs')->label('Costs')->numeric(),
                Forms\Components\TextInput::make('decision')->label('Decision waiting')->required()->maxLength(180),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('week_of')->label('Week')->date()->sortable(),
                Tables\Columns\TextColumn::make('revenue')->label('Revenue')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('costs')->label('Costs')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('decision')->label('Decision waiting')->searchable()->sortable(),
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
