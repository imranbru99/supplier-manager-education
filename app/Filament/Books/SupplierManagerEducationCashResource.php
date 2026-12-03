<?php

namespace App\Filament\Books;

use App\Filament\Books\SupplierManagerEducationCashResource\Pages;
use App\Models\SupplierManagerEducationCash;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class SupplierManagerEducationCashResource extends Resource
{
    protected static ?string $model = SupplierManagerEducationCash::class;

    protected static ?string $navigationIcon = 'heroicon-o-banknotes';

    protected static ?string $navigationLabel = 'Money · Quietroom';

    protected static ?string $modelLabel = 'Money · Quietroom';

    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('currency_code')->label('Currency')->required()->maxLength(180),
                Forms\Components\Textarea::make('money_note')->label('Money note')->rows(4)->columnSpanFull(),
                Forms\Components\DatePicker::make('due_on')->label('Due'),
                Forms\Components\TextInput::make('net_amount')->label('Net')->numeric(),
                Forms\Components\TextInput::make('paid_amount')->label('Paid')->numeric(),
                Forms\Components\Select::make('money_state')->label('Money state')->options(['draft' => 'Draft', 'sent' => 'Sent', 'partial' => 'Partial', 'paid' => 'Paid'])->required(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('currency_code')->label('Currency')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('money_note')->label('Money note')->limit(40)->toggleable(),
                Tables\Columns\TextColumn::make('due_on')->label('Due')->date()->sortable(),
                Tables\Columns\TextColumn::make('net_amount')->label('Net')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('paid_amount')->label('Paid')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('money_state')->label('Money state')->badge()->searchable(),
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
