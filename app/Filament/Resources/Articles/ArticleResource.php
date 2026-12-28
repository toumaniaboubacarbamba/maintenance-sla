<?php

namespace App\Filament\Resources\Articles;

use App\Models\Article;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ArticleResource extends Resource
{
    protected static ?string $model = Article::class;
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-book-open';
    protected static ?string $navigationLabel = 'Base de connaissances';
    protected static ?string $modelLabel = 'article';
    protected static ?string $pluralModelLabel = 'articles';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('title')->label('Titre')->required()->maxLength(255),
            Select::make('category')->label('Catégorie')->options(Article::CATEGORIES)->required(),
            Textarea::make('content')->label('Solution, étape par étape')->required()->rows(12)->columnSpanFull(),
            Toggle::make('published')
    ->label('Visible par les demandeurs')
    ->visible(fn () => \Illuminate\Support\Facades\Auth::user()?->role === 'admin'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('updated_at', 'desc')
            ->columns([
                TextColumn::make('title')->label('Titre')->searchable(['title', 'content']),
                TextColumn::make('category')->label('Catégorie')->badge(),
                IconColumn::make('published')->label('Publié')->boolean(),
                TextColumn::make('updated_at')->label('Mis à jour le')->dateTime('d/m/Y'),
            ])
            ->recordActions([
    \Filament\Actions\Action::make('lire')
        ->label('Lire')
        ->icon('heroicon-o-eye')
        ->modalHeading(fn (Article $record) => $record->title)
        ->modalContent(fn (Article $record) => view('filament.article', ['article' => $record]))
        ->modalSubmitAction(false)
        ->modalCancelActionLabel('Fermer'),
    EditAction::make(),
]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListArticles::route('/'),
            'create' => Pages\CreateArticle::route('/create'),
            'edit' => Pages\EditArticle::route('/{record}/edit'),
        ];
    }
}
