<?php

namespace App\Filament\Resources\MyTickets;

use App\Filament\Resources\MyTickets\Pages\CreateMyTicket;
use App\Filament\Resources\MyTickets\Pages\ListMyTickets;
use App\Filament\Resources\MyTickets\Schemas\MyTicketForm;
use App\Filament\Resources\MyTickets\Tables\MyTicketsTable;
use App\Models\Ticket;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class MyTicketResource extends Resource
{
    protected static ?string $model = Ticket::class;

    protected static ?string $slug = 'mes-demandes';

    protected static ?string $navigationLabel = 'Mes demandes';

    protected static ?string $modelLabel = 'demande';

    protected static ?string $pluralModelLabel = 'demandes';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPaperAirplane;

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'title';

    public static function canAccess(): bool
    {
        return Auth::check();
    }

    public static function canCreate(): bool
    {
        return Auth::check();
    }

    public static function canEdit(Model $record): bool
    {
        return false;
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->where('created_by', Auth::id());
    }

    public static function form(Schema $schema): Schema
    {
        return MyTicketForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return MyTicketsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListMyTickets::route('/'),
            'create' => CreateMyTicket::route('/create'),
        ];
    }
}
