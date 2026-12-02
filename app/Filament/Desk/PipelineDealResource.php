<?php

namespace App\Filament\Desk;

use App\Filament\Desk\PipelineDealResource\Pages;
use App\Models\PipelineDeal;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PipelineDealResource extends Resource
{
    protected static ?string $model = PipelineDeal::class;

    protected static ?string $navigationIcon = 'heroicon-o-view-columns';

    protected static ?string $navigationLabel = 'Pipeline';

    protected static ?string $modelLabel = 'Sales Pipeline';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('deal')->label('Deal')->required()->maxLength(180),
                Forms\Components\Select::make('stage')->label('Stage')->options(['new' => 'New', 'talking' => 'Talking', 'proposal' => 'Proposal', 'won' => 'Won', 'lost' => 'Lost'])->required(),
                Forms\Components\TextInput::make('amount')->label('Amount')->numeric(),
                Forms\Components\TextInput::make('blocker')->label('Blocker')->required()->maxLength(180),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('deal')->label('Deal')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('stage')->label('Stage')->badge()->searchable(),
                Tables\Columns\TextColumn::make('amount')->label('Amount')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('blocker')->label('Blocker')->searchable()->sortable(),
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
