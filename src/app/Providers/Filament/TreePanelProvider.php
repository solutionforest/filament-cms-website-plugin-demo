<?php

namespace App\Providers\Filament;

use Filament\Widgets\FilamentInfoWidget;
use App\Filament\Clusters\TreePlugin\ProductCategoryResource;
use App\Providers\Filament\Concerns\ConfiguresDemoPanel;
use App\Support\PluginInfo;
use Filament\Panel;
use Filament\PanelProvider;
use LaraZeus\SpatieTranslatable\SpatieTranslatablePlugin;

class TreePanelProvider extends PanelProvider
{
    use ConfiguresDemoPanel;

    public function panel(Panel $panel): Panel
    {
        $key = PluginInfo::TREE;
        $id = PluginInfo::panelId($key);

        return $this->configureDemoPanel($panel, $key)
            ->id($id)
            ->path($id)
            ->plugin(SpatieTranslatablePlugin::make()->defaultLocales(config('filament-cms.locales')))
            ->resources([
                ProductCategoryResource::class,
            ])
            ->pages([])
            ->widgets([])
            ->homeUrl(fn (): string => ProductCategoryResource::getUrl(panel: $id));
    }
}
