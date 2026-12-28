<?php

namespace App\Filament\Actions;

use App\Models\Ticket;
use App\Models\User;
use Filament\Actions\Action;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Auth;

class SuiviAction
{
    public static function make(): Action
    {
        return Action::make('suivi')
            ->label('Suivi')
            ->icon('heroicon-o-chat-bubble-left-right')
            ->modalHeading(fn (Ticket $record) => "Suivi : {$record->title}")
            ->modalContent(fn (Ticket $record) => view('filament.suivi', [
                'ticket' => $record,
                'comments' => $record->comments()->with('user')->oldest()->orderBy('id')->get(),
            ]))
            ->schema([
                Textarea::make('body')->label('Votre commentaire')->required()->maxLength(2000)->rows(3),
            ])
            ->modalSubmitActionLabel('Envoyer')
            ->action(function (array $data, Ticket $record) {
                $record->comments()->create(['user_id' => Auth::id(), 'body' => $data['body']]);

                // Prévenir les autres participants, jamais l'auteur
                $destinataires = User::where('role', 'admin')->get()
                    ->push($record->declarant, $record->technician)
                    ->filter()
                    ->unique('id')
                    ->reject(fn (User $user) => $user->id === Auth::id());

                foreach ($destinataires as $user) {
                    $user->notifyNow(
                        Notification::make()
                            ->title("Nouveau commentaire : {$record->title}")
                            ->toDatabase()
                    );
                }

                Notification::make()->title('Commentaire envoyé')->success()->send();
            });
    }
}
