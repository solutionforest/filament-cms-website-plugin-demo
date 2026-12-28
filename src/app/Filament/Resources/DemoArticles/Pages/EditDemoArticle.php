<?php

namespace App\Filament\Resources\DemoArticles\Pages;

use App\Filament\Resources\DemoArticles\DemoArticleResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use SolutionForest\FilamentUnsavedChangesBar\Concerns\HasUnsavedChangesBar;

class EditDemoArticle extends EditRecord
{
    use HasUnsavedChangesBar;

    protected static string $resource = DemoArticleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
