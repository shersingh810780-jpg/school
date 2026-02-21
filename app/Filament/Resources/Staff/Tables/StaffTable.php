<?php

namespace App\Filament\Resources\Staff\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;


class StaffTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                ->label('Name'),
                TextColumn::make('start_date')
                ->label('Start Date'),
                TextColumn::make('salary')
                ->label('Salary'),
                TextColumn::make('address')
                ->label('Adress'),
                TextColumn::make('phone_number')
                ->label('Phone Number'),
                TextColumn::make('email')
                ->label('Email'),
                TextColumn::make('designation')
                ->label('Designation'),
                TextColumn::make('document')
                ->label('Document')
                ->formatStateUsing(function ($state) {
     
                if ($state) {
                                 return '<a href="'.asset('storage/'.$state).'" target="_blank" class="text-primary underline">Open</a>';

                }
                return 'No Document';
            })->html(),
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
