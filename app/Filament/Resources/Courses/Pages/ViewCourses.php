<?php

namespace App\Filament\Resources\Courses\Pages;

use App\Filament\Resources\Courses\CoursesResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewCourses extends ViewRecord
{
    protected static string $resource = CoursesResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
