<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Schemas\Schema;
use App\Models\User;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Illuminate\Support\Facades\Auth;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                //
                TextInput::make('name')->label('Nom')->required(),
TextInput::make('email')->email()->required()->unique(ignoreRecord: true),
TextInput::make('password')
    ->label('Mot de passe')
    ->password()
    ->minLength(8)
    ->required(fn (string $operation) => $operation === 'create')
    ->dehydrated(fn (?string $state) => filled($state)),
Select::make('role')
    ->label('Rôle')
    ->options(['admin' => 'Admin', 'technicien' => 'Technicien', 'client' => 'Client'])
    ->required()
    ->live()
    ->disabled(fn (?User $record) => $record?->id === Auth::id()),
Select::make('client_id')
    ->label('Entreprise')
    ->relationship('client', 'name')
    ->visible(fn ($get) => $get('role') === 'client')
    ->required(),
            ]);
    }
}
