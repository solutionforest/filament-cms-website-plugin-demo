<?php

namespace App\Providers\Filament;

use App\Filament\Resources\DemoArticles\DemoArticleResource;
use App\Providers\Filament\Concerns\ConfiguresDemoPanel;
use App\Support\PluginInfo;
use Filament\Panel;
use Filament\PanelProvider;
use SolutionForest\FilamentUnsavedChangesBar\UnsavedChangesBarPlugin;

class UnsavedChangesPanelProvider extends PanelProvider
{
    use ConfiguresDemoPanel;

    public function panel(Panel $panel): Panel
    {
        $key = PluginInfo::UNSAVED_CHANGES_BAR;
        $id = PluginInfo::panelId($key);

        return $this->configureDemoPanel($panel, $key)
            ->id($id)
            ->path($id)
            ->plugin(UnsavedChangesBarPlugin::make())
            ->resources([
                DemoArticleResource::class,
            ])
            ->widgets([])
            ->homeUrl(fn (): string => DemoArticleResource::getUrl(panel: $id));
    }
}
