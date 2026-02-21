<?php

namespace App\Filament\Resources\Salaries\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;




class SalaryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                DatePicker::make('date')
                ->default(today())
                ->required(),
                Select::make('staff_id')
                ->relationship('staffs','name')
                ->reactive()
                ->afterStateUpdated(function($state, callable $set){
                    if($state){
                        $staff = \App\Models\Staffs::find($state);
                     if($staff){
                       $set('amount',$staff->salary ?? 0);
                      }
                    }else{
                        $set('amount',null);
                    }
                }),

                TextInput::make('amount')
                ->numeric()->prefix('$')->readOnly(),   

                Select::make('payment_mode')
                ->required()
                ->options([
                   'cash'=>'Cash',
                   'bank_transfer'=>'Bank Transfer',
                   'cheque'=>'Cheque',
                   'phone_pay'=>'Phone Pay'
               ])->preload(),

               Textarea::make('notes'),
               
               Toggle::make('is_paid')
                ->label('Paid')
                ->default(false)
                ->onColor('success')
                ->offColor('danger')
                ->dehydrated(true),
            ]);
    }
}
