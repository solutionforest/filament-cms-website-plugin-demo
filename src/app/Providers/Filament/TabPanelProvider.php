<?php

namespace App\Providers\Filament;

use App\Filament\Clusters\TabPlugin\Resources\ProductCategories\ProductCategoryResource;
use App\Support\PluginInfo;
use App\Providers\Filament\Concerns\ConfiguresDemoPanel;
use Filament\Panel;
use Filament\PanelProvider;

class TabPanelProvider extends PanelProvider
{
    use ConfiguresDemoPanel;

    public function panel(Panel $panel): Panel
    {
        $key = PluginInfo::TAB_PLUGIN;
        $id = PluginInfo::panelId($key);

        return $this->configureDemoPanel($panel, $key)
            ->id($id)
            ->path($id)
            ->resources([
                ProductCategoryResource::class,
            ])
            ->widgets([])
            ->homeUrl(fn (): string => ProductCategoryResource::getUrl(panel: $id));
    }
}
