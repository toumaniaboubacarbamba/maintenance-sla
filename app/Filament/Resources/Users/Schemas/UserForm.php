<?php

namespace App\Filament\Resources\Users\Schemas;

use App\Models\User;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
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
                    ->options([
                        'admin' => 'Super-admin (Service Technique)',
                        'responsable' => 'Responsable de service',
                        'technicien' => 'Membre / Technicien',
                        'client' => 'Demandeur',
                    ])
                    ->required()
                    ->live()
                    ->disabled(fn (?User $record) => $record?->id === Auth::id()),
                Select::make('client_id')
                    ->label('Service')
                    ->relationship('client', 'name')
                    ->searchable()
                    ->preload()
                    ->visible(fn ($get): bool => in_array($get('role'), ['responsable', 'technicien', 'client'], true))
                    ->required(fn ($get): bool => in_array($get('role'), ['responsable', 'technicien'], true)),
            ]);
    }
}
