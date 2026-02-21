<?php

namespace App\Filament\Resources\Courses\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;



class CoursesForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                           ->required(),
               Select::make('status')
                       ->options([
                         'active'=>'active',
                         'inactive'=>'inactive'
                       ])->required(),
 
            ]);
    }
    
}
