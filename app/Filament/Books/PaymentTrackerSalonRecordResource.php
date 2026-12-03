<?php

namespace App\Filament\Books;

use App\Filament\Books\PaymentTrackerSalonRecordResource\Pages;
use App\Models\PaymentTrackerSalonRecord;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PaymentTrackerSalonRecordResource extends Resource
{
    protected static ?string $model = PaymentTrackerSalonRecord::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationLabel = 'Payment Tracker Salon';

    protected static ?string $modelLabel = 'Payment Tracker Salon';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('service_name')->label('Service')->required()->maxLength(180),
                Forms\Components\TextInput::make('stylist_name')->label('Stylist')->required()->maxLength(180),
                Forms\Components\Toggle::make('retail_added')->label('Retail added'),
                Forms\Components\TextInput::make('reference_code')->label('Reference')->required()->maxLength(180),
                Forms\Components\TextInput::make('tax_amount')->label('Tax')->numeric(),
                Forms\Components\TextInput::make('source_name')->label('Source')->required()->maxLength(180),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('service_name')->label('Service')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('stylist_name')->label('Stylist')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('retail_added')->label('Retail added')->boolean(),
                Tables\Columns\TextColumn::make('reference_code')->label('Reference')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('tax_amount')->label('Tax')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('source_name')->label('Source')->searchable()->sortable(),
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
