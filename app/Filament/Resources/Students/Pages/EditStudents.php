<?php

namespace App\Filament\Resources\Students\Pages;

use App\Filament\Resources\Students\StudentsResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;
use App\Mail\StudentUpdatedMail;
use Illuminate\Support\Facades\Mail;

class EditStudents extends EditRecord
{
    protected static string $resource = StudentsResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
     public function getRedirectUrl(): string
    {
        return url('admin/students');
    }


    protected function afterSave():void
    {
        $student =$this->record;

        Mail::to($student->email)
           ->send(new StudentUpdatedMail($student->name));
    }
}
