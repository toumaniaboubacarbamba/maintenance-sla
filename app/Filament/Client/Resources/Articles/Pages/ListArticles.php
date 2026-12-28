<?php

namespace App\Filament\Client\Resources\Articles\Pages;

use App\Filament\Client\Resources\Articles\ArticleResource;
use Filament\Resources\Pages\ListRecords;

class ListArticles extends ListRecords
{
    protected static string $resource = ArticleResource::class;
}
