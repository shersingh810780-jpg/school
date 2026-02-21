<?php

namespace App\Filament\Resources\Staff\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\fileUpload;




class StaffForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                ->required(),
                DatePicker::make('start_date')
                ->default(today())->required(),
                TextInput::make('salary')
                ->required()->prefix('$')->numeric(),
                TextInput::make('address')
                ->required(),
                TextInput::make('phone_number')
                ->required()
                ->tel()
                ->prefixIcon('heroicon-o-phone')
                ->maxLength(10)
                ->rule('digits:10'),
                TextInput::make('email')
                ->email()->required(),
                Select::make('designation')
                ->required()
                ->options([
                    'Manager' => 'Manager',
                    'Assistant_Manager' => 'Assistant Manager',
                    'HR_Executive' => 'HR Executive',
                    'Developer' => 'Developer',
                    'Designer' => 'Designer',
                    'Accountant' => 'Accountant'
                ])->preload(),
                fileUpload::make('document')
                ->required()
                ->directory('staffDocument')
                ->disk('public')
                ->acceptedFileTypes(['application/pdf'])
                ->visibility('public')->storeFileNamesIn('original_name'),




            ]);
    }
}
