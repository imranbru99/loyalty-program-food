<?php

namespace App\Filament\Books;

use App\Filament\Books\LoyaltyProgramFoodRecordResource\Pages;
use App\Models\LoyaltyProgramFoodRecord;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class LoyaltyProgramFoodRecordResource extends Resource
{
    protected static ?string $model = LoyaltyProgramFoodRecord::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationLabel = 'Loyalty Program Food';

    protected static ?string $modelLabel = 'Loyalty Program Food';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('member_code')->label('Member code')->required()->maxLength(180),
                Forms\Components\TextInput::make('points_balance')->label('Points')->numeric(),
                Forms\Components\Select::make('tier_name')->label('Tier')->options(['guest' => 'Guest', 'silver' => 'Silver', 'gold' => 'Gold', 'house' => 'House'])->required(),
                Forms\Components\Toggle::make('reward_ready')->label('Reward ready'),
                Forms\Components\DatePicker::make('opened_on')->label('Opened'),
                Forms\Components\DatePicker::make('due_on')->label('Due'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('member_code')->label('Member code')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('points_balance')->label('Points')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('tier_name')->label('Tier')->badge()->searchable(),
                Tables\Columns\IconColumn::make('reward_ready')->label('Reward ready')->boolean(),
                Tables\Columns\TextColumn::make('opened_on')->label('Opened')->date()->sortable(),
                Tables\Columns\TextColumn::make('due_on')->label('Due')->date()->sortable(),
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
