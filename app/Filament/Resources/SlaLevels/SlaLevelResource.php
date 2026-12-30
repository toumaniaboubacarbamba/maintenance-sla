<?php

namespace App\Filament\Resources\SlaLevels;

use App\Filament\Resources\SlaLevels\Pages\CreateSlaLevel;
use App\Filament\Resources\SlaLevels\Pages\EditSlaLevel;
use App\Filament\Resources\SlaLevels\Pages\ListSlaLevels;
use App\Filament\Resources\SlaLevels\Schemas\SlaLevelForm;
use App\Filament\Resources\SlaLevels\Tables\SlaLevelsTable;
use App\Models\SlaLevel;
use App\Models\User;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class SlaLevelResource extends Resource
{
    protected static ?string $model = SlaLevel::class;

    protected static ?string $modelLabel = 'niveau SLA';

    protected static ?string $pluralModelLabel = 'niveaux SLA';

    public static function canAccess(): bool
    {
        /** @var User $user */
        $user = Auth::user();

        return $user->isAdmin();
    }

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClock;

    protected static ?int $navigationSort = 11;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return SlaLevelForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SlaLevelsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListSlaLevels::route('/'),
            'create' => CreateSlaLevel::route('/create'),
            'edit' => EditSlaLevel::route('/{record}/edit'),
        ];
    }
}
