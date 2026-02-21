<?php

namespace App\Filament\Resources\Payments\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Textarea;
use Carbon\Carbon; 
use App\Models\Students;
use App\Models\Payments;


class PaymentsForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                DatePicker::make('date')
                    ->default(today())->required(),
                Select::make('student_id')
                    ->relationship('students','name')
                    ->preload()
                    ->searchable()
                    ->reactive()
                    ->afterStateUpdated(function($state, callable $set){

                        $student = Students::find($state);

                        if(! $student) return;

                        $joinDate = Carbon::parse($student->start_date);
                        $months = max($joinDate->diffInMonths(now()), 1);

                        $totalfees = $student->fees * $months;

                        $paid = Payments::where('student_id', $student->id)->sum('amount');

                        $pending = max($totalfees - $paid,0);

                        $set('pending_amount', $pending);
                        $set('advance_amount',0);
                    }),
                TextInput::make('pending_amount')
                    ->prefix('$')->numeric()
                    ->readOnly(),

                TextInput::make('amount')
                    ->numeric()
                    ->prefix('$')
                    ->reactive()
                    ->afterStateUpdated(function($state,callable $set,$get,$livewire){
                        $newAmount = (float) $state;

                        if($livewire instanceof \Filament\Resources\Pages\EditRecord){
                            $record = $livewire->getRecord();

                            $oldAmount = (float) $record->amount;

                            $oldPending = (float) $record->pending_amount;
                            $extraPay = max($newAmount - $oldAmount, 0);

                            if($extraPay <= $oldPending){
                                $set('pending_amount', $oldPending - $extraPay);
                                $set('advance_amount',0);

                            }else{
                                $set('pending_amount',0);
                                $set('advance_amount', $extraPay - $oldPending);
                            }
                            return;
                        }
                         $basePending = (float) $get('pending_amount');

                    if ($newAmount <= $basePending) {
                        $set('pending_amount', $basePending - $newAmount);
                        $set('advance_amount', 0);
                    } else {
                        $set('pending_amount', 0);
                        $set('advance_amount', $newAmount - $basePending);
                    }
                })->live(onBlur: true),
                
                TextInput::make('advance_amount')
                    ->prefix('$')->numeric(),
                Select::make('payment_mode')
                    ->required()
                    ->options([
                            'cash'=>'cash',
                         'upi'=>'UPI',
                         'bank'=>'Bank Transfer',
                     ]),
                Textarea::make('description'),
            ]);
    }
}
