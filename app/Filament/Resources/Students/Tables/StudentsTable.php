<?php

namespace App\Filament\Resources\Students\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Forms\Components\DatePicker;
use Filament\Tables\Filters\Filter;
use Illuminate\Database\Eloquent\Builder;


class StudentsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                 ImageColumn::make('image')
                ->label('Student Image')
                ->circular()->size(80)->toggleable(),
                TextColumn::make('name')
                ->searchable()
                ->label('Name')->toggleable(),
                TextColumn::make('courses.name')
                ->label('Courses')->toggleable(),
                TextColumn::make('email')
                ->label('Email')->toggleable(),
                TextColumn::make('dob')
                ->label('Date Of Birth')->toggleable(),
                TextColumn::make('start_date')
                ->label('Start Date')->toggleable(),
                TextColumn::make('phone_number')
                ->label('Phone Number')->toggleable(),
                TextColumn::make('aadhar_number')
                ->label('Aadhar Number')->toggleable(),
                TextColumn::make('fees')
                ->label('Monthaly Fees')->toggleable(),
                 TextColumn::make('status')
                ->label('Status')->toggleable(),
                


            ])
            ->filters([
                 Filter::make('start_date')
        ->form([
            DatePicker::make('from')->label('Start'),
            DatePicker::make('fromto')->label('End'),
        ])
        ->query(function (Builder $query, array $data): Builder {
            return $query
                ->when(
                    $data['from'] ?? null,
                    fn (Builder $q, $date) => $q->whereDate('start_date', '>=', $date)
                )
                ->when(
                    $data['fromto'] ?? null,
                    fn (Builder $q, $date) => $q->whereDate('start_date', '<=', $date)
                )
                ->orderBy('start_date', 'asc');
        }),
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
