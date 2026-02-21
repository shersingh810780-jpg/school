<?php

namespace App\Filament\Resources\Expenses\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Textarea;



class ExpensesForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                 DatePicker::make('date')
                 ->default(today())
                 ->required(),

                 Select::make('category')
                 ->options([
                     'rent'        => 'Rent',
                    'electricity' => 'Electricity',
                    'internet'    => 'Internet',
                    'salary'      => 'Salary',
                    'maintenance' => 'Maintenance',
                    'office'      => 'Office Supplies',
                    'marketing'   => 'Marketing',
                    'travel'      => 'Travel',
                    'other'       => 'Other',
                 ])->required()->preload()->searchable(),

                 TextInput::make('amount')
                 ->required()->numeric(),
                 Select::make('payment_mode')
                 ->required()
                 ->options([
                     'cash' => 'Cash ',
                    'upi'  => 'UPI',
                    'bank' => 'Bank Transfer',

                 ])->preload()->searchable(),

                 Textarea::make('description')
            ]);
    }
}
