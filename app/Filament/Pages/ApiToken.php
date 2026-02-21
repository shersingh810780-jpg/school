<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use Filament\Notifications\Notification;


class ApiToken extends Page
{
    protected string $view = 'filament.pages.api-token';
    public function generate()
{
    $user = auth()->user();

    $user->tokens()->delete();

    $token = $user->createToken('filament-api')->plainTextToken;

    Notification::make()
        ->title('API Token Generated')
        ->body($token)
        ->success()
        ->send();
}
}
