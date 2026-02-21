<?php

namespace App\Filament\Resources\Students\Pages;

use App\Filament\Resources\Students\StudentsResource;
use Filament\Resources\Pages\CreateRecord;
use App\Mail\StudentWelcomeMail;
use Illuminate\Support\Facades\Mail;

class CreateStudents extends CreateRecord
{
    protected static string $resource = StudentsResource::class;

     public function getRedirectUrl(): string
    {
        return url('admin/students');
    }

    protected function afterCreate():void
    {
        $student = $this->record;

        Mail::to($student->email)
            ->send(new StudentWelcomeMail(
                $student->name,
            ));
    }
}
