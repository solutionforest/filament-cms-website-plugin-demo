<?php

namespace App\Filament\Resources\DemoArticles\Pages;

use App\Filament\Resources\DemoArticles\DemoArticleResource;
use Filament\Resources\Pages\CreateRecord;
use SolutionForest\FilamentUnsavedChangesBar\Concerns\HasUnsavedChangesBar;

class CreateDemoArticle extends CreateRecord
{
    use HasUnsavedChangesBar;

    protected static string $resource = DemoArticleResource::class;
}
