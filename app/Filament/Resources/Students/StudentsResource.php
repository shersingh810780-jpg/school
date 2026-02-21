<?php

namespace App\Filament\Resources\Students;

use App\Filament\Resources\Students\Pages\CreateStudents;
use App\Filament\Resources\Students\Pages\EditStudents;
use App\Filament\Resources\Students\Pages\ListStudents;
use App\Filament\Resources\Students\Pages\ViewStudents;
use App\Filament\Resources\Students\Schemas\StudentsForm;
use App\Filament\Resources\Students\Schemas\StudentsInfolist;
use App\Filament\Resources\Students\Tables\StudentsTable;
use App\Models\Students;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class StudentsResource extends Resource
{
    protected static ?string $model = Students::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return StudentsForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return StudentsInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return StudentsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListStudents::route('/'),
            'create' => CreateStudents::route('/create'),
            'view' => ViewStudents::route('/{record}'),
            'edit' => EditStudents::route('/{record}/edit'),
        ];
    }

    // public static function shouldRegisterNavigation():bool
    // {
    //     return auth()->user()?->can('view student');
    // }

    // public static function canViewAny():bool
    // {
    //     return auth()->user()?->can('view student');
    // }
    // public static function canCreate():bool
    // {
    //     return auth()->user()?->can('create student');
    // }
    // public static function canEdit($record):bool
    // {
    //     return auth()->user()?->can('edit student');
    // }
    // public static function canDelete($record):bool
    // {
    //     return auth()->user()?->can('delete student');
    // }
   
}

