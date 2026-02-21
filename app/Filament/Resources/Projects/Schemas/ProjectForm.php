<?php

namespace App\Filament\Resources\Projects\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;



class ProjectForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('project_name')
                ->required(),
                DatePicker::make('start_date')
                ->required()
                ->default(today())
                ->minDate(fn ($record) => $record?->start_date ?? today()),
                TextInput::make('domain')
                ->required(),
                TextInput::make('advance_payment')
                ->required()->numeric()
                ->prefix('$'),
                TextInput::make('total_amount')
                ->numeric()->prefix('$')
                
                ->required(),
                TextInput::make('due_payment')
                ->required()
                ->numeric()->prefix('$'),
                TextInput::make('technology')
                ->required(),
                Select::make('status')
                ->required()
                ->options([
                    'pending' => 'Pending',
                    'running' => 'Running',
                    'completed' => 'Completed',
                ])->searchable()->preload(),
                TextInput::make('client_name')
                ->required(),
                TextInput::make('client_contact_number')
                ->required()->numeric()->tel()->maxLength(10),
                TextInput::make('client_email')
                ->required()->email(),
                TextInput::make('client_address')
                ->required(),
                FileUpload::make('agreement')
                ->directory('agreement')
                ->required(),
                TextInput::make('license_key')
                ->default(fn () =>Str::random(30))
                ->disabled()
                ->dehydrated(false)
                ->hiddenOn('create')
                ->visible(fn ($live) => !($live instanceof CreateRecord)),

            ]);
    }
}
