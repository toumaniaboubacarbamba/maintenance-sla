<?php

namespace App\Filament\Client\Resources\Articles;

use App\Models\Article;
use Filament\Actions\Action;
use Filament\Resources\Resource;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ArticleResource extends Resource
{
    protected static ?string $model = Article::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-book-open';

    protected static ?string $navigationLabel = 'Base de connaissances';

    protected static ?string $modelLabel = 'article';

    protected static ?string $pluralModelLabel = 'articles';

    // Les demandeurs ne voient que les articles publiés
    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->where('published', true);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')->label('Titre')->searchable(['title', 'content']),
                TextColumn::make('category')->label('Catégorie')->badge(),
            ])
            ->filters([
                SelectFilter::make('category')
                    ->label('Catégorie')
                    ->options(Article::CATEGORIES),
            ])
            ->recordActions([
                Action::make('lire')
                    ->label('Lire')
                    ->icon('heroicon-o-eye')
                    ->modalHeading(fn (Article $record) => $record->title)
                    ->modalContent(fn (Article $record) => view('filament.article', ['article' => $record]))
                    ->modalSubmitAction(false)
                    ->modalCancelActionLabel('Fermer'),
            ]);
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ListArticles::route('/')];
    }
}
