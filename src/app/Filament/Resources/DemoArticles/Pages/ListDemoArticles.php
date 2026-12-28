<?php

namespace App\Filament\Resources\DemoArticles\Pages;

use App\Filament\Resources\DemoArticles\DemoArticleResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListDemoArticles extends ListRecords
{
    protected static string $resource = DemoArticleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
