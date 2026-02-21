<?php

namespace App\Filament\Resources\Students\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Components\Wizard;
use Filament\Schemas\Components\Wizard\Step;



class StudentsForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Wizard::make([
                    Wizard\Step::make('Basic Info')
                        ->schema([
                            TextInput::make('name')->required(),
                            Select::make('course_id')
                                ->relationship('courses', 'name')
                                ->preload()
                                ->searchable(),
                            TextInput::make('email')->required()->email(),
                            DatePicker::make('dob')->required(),
                        ])->columnSpanFull()->columns(2),
                    Wizard\Step::make('Additional Info')
                        ->schema([
                            DatePicker::make('start_date')->default(today())->required(),
                            TextInput::make('phone_number')->required()->numeric()->maxLength(10),
                            TextInput::make('aadhar_number')->required()->numeric()->maxLength(12),
                            TextInput::make('fees')->required()->numeric(),
                            Select::make('status')
                                ->options([
                                    'active' => 'active',
                                    'completed' => 'completed',
                                    'left' => 'left',
                                ])
                                ->required(),
                            FileUpload::make('image')
                                ->label('Student Image')
                                ->required()
                                ->directory('studentPhoto')
                                ->image(),
                        ])->columnSpanFull()->columns(2),
                ])
            ]);
    }
}
