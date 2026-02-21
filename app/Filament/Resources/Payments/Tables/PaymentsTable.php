<?php

namespace App\Filament\Resources\Payments\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumns;


class PaymentsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('date')
                ->label('Date')->toggleable(),
                 TextColumn::make('students.name')
                ->label('Students')->toggleable(),
                 TextColumn::make('amount')
                ->label('Amount')->toggleable(),
                 TextColumn::make('pending_amount')
                ->label('Pending Amount')->toggleable(),
                 TextColumn::make('advance_amount')
                ->label('Advance Amount')->toggleable(),
                 TextColumn::make('description')
                ->label('Description')->toggleable(),

            ])
            ->filters([
                //
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
