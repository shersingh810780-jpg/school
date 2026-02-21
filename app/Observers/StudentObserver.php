<?php

namespace App\Observers;

use App\Models\Students;
use App\Services\SmsService;
use Illuminate\Support\Facades\Mail;
use App\Mail\StudentUpdatedMail;

class StudentObserver
{
    /**
     * Handle the Student "created" event.
     */
    public function created(Students $student): void
    {
        $phone = $student->phone_number;

        $message = "Dear {$student->name}, 
        You have been successfully registered in our institute. 
        Thank you!";

        SmsService::send($phone, $message);
    }

    /**
     * Handle the Student "updated" event.
     */
    public function updated(Students $students): void
    {
         if (!request()->is('admin/*')) {
            return;
        }
        

        Mail::to($students->email)
            ->send(new StudentUpdatedMail($students->name));
    }

    /**
     * Handle the Student "deleted" event.
     */
    public function deleted(Students $students): void
    {
        //
    }

    /**
     * Handle the Student "restored" event.
     */
    public function restored(Students $students): void
    {
        //
    }

    /**
     * Handle the Student "force deleted" event.
     */
    public function forceDeleted(Students $students): void
    {
        //
    }
}
