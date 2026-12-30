<?php

namespace App\Filament\Actions;

use App\Models\Ticket;
use App\Models\User;
use Filament\Actions\Action;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class SuiviAction
{
    public static function make(): Action
    {
        return Action::make('suivi')
            ->label('Suivi')
            ->icon('heroicon-o-chat-bubble-left-right')
            ->modalHeading(fn (Ticket $record) => 'Suivi : '.Str::limit($record->title, 80))
            ->modalContent(fn (Ticket $record) => view('filament.suivi', [
                'ticket' => $record->loadMissing(['client', 'slaLevel', 'technician']),
                'comments' => $record->comments()->with('user')->oldest()->orderBy('id')->get(),
            ]))
            ->schema([
                Textarea::make('body')->label('Votre commentaire')->required()->maxLength(2000)->rows(3),
            ])
            ->modalSubmitActionLabel('Envoyer')
            ->action(function (array $data, Ticket $record) {
                $record->comments()->create(['user_id' => Auth::id(), 'body' => $data['body']]);

                // Prévenir les autres participants (super-admins, responsables du service, déclarant, assigné), jamais l'auteur
                $responsables = User::where('role', 'responsable')
                    ->where('client_id', $record->client_id)
                    ->get();

                $destinataires = User::where('role', 'admin')->get()
                    ->merge($responsables)
                    ->push($record->declarant, $record->technician)
                    ->filter()
                    ->unique('id')
                    ->reject(fn (User $user): bool => $user->id === Auth::id());

                $titre = Str::limit($record->title, 80);

                foreach ($destinataires as $user) {
                    $user->notifyNow(
                        Notification::make()
                            ->title("Nouveau commentaire : {$titre}")
                            ->toDatabase()
                    );
                }

                Notification::make()->title('Commentaire envoyé')->success()->send();
            });
    }
}
