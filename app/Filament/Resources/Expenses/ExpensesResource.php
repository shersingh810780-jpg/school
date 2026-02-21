<?php

namespace App\Filament\Resources\Expenses;

use App\Filament\Resources\Expenses\Pages\CreateExpenses;
use App\Filament\Resources\Expenses\Pages\EditExpenses;
use App\Filament\Resources\Expenses\Pages\ListExpenses;
use App\Filament\Resources\Expenses\Pages\ViewExpenses;
use App\Filament\Resources\Expenses\Schemas\ExpensesForm;
use App\Filament\Resources\Expenses\Schemas\ExpensesInfolist;
use App\Filament\Resources\Expenses\Tables\ExpensesTable;
use App\Models\Expenses;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ExpensesResource extends Resource
{
    protected static ?string $model = Expenses::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return ExpensesForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return ExpensesInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ExpensesTable::configure($table);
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
            'index' => ListExpenses::route('/'),
            'create' => CreateExpenses::route('/create'),
            'view' => ViewExpenses::route('/{record}'),
            'edit' => EditExpenses::route('/{record}/edit'),
        ];
    }

    public static function shouldRegisterNavigation():bool
    {
        return auth()->user()?->can('view expense');
    }

    public static function canViewAny():bool
    {
        return auth()->user()?->can('view expense');
    }
    public static function canEdit($record):bool 
    {
        return auth()->user()?->can('edit expense');
    }
    public static function canDelete($record):bool
    {
        return auth()->user()?->can('delete expense');
    }
    public static function canCreate():bool
    {
        return auth()->user()?->can('create expense');
    }
}
