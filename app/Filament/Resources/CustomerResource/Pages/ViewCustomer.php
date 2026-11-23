<?php

namespace App\Filament\Resources\CustomerResource\Pages;

use App\Filament\Resources\CustomerResource;
use Filament\Actions;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ViewRecord;

class ViewCustomer extends ViewRecord
{
    protected static string $resource = CustomerResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('setPassword')
                ->label('Set new password')
                ->icon('heroicon-o-key')
                ->color('warning')
                ->modalDescription('Use this for customers without an email. Give them the new password and ask them to change it after logging in.')
                ->form([
                    TextInput::make('password')->label('New password')->password()->revealable()->required()->minLength(8)->maxLength(100),
                ])
                ->action(function (array $data) {
                    $this->record->update(['password' => $data['password']]);
                    Notification::make()->title('Password updated')->success()->send();
                }),
        ];
    }
}