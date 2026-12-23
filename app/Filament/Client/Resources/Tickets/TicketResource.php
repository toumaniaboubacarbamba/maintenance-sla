<?php

namespace App\Filament\Client\Resources\Tickets;

use App\Filament\Client\Resources\Tickets\Pages\CreateTicket;
use App\Filament\Client\Resources\Tickets\Pages\EditTicket;
use App\Filament\Client\Resources\Tickets\Pages\ListTickets;
use App\Filament\Client\Resources\Tickets\Schemas\TicketForm;
use App\Filament\Client\Resources\Tickets\Tables\TicketsTable;
use App\Models\Ticket;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;
class TicketResource extends Resource
{
    protected static ?string $model = Ticket::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return TicketForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return TicketsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    /* public static function getPages(): array
    {
        return [
            'index' => ListTickets::route('/'),
            'create' => CreateTicket::route('/create'),
            'edit' => EditTicket::route('/{record}/edit'),
        ];
    } */
    protected static ?string $modelLabel = 'incident';

public static function getEloquentQuery(): \Illuminate\Database\Eloquent\Builder
{
    return parent::getEloquentQuery()->where('client_id', Auth::user()->client_id);
}

public static function getPages(): array
{
    return [
        'index' => Pages\ListTickets::route('/'),
        'create' => Pages\CreateTicket::route('/create'),
    ];
}
}
