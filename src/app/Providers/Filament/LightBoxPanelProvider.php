<?php

namespace App\Providers\Filament;

use App\Filament\Clusters\SimpleLightBoxPlugin\Resources\ProductCategoryResource;
use App\Support\PluginInfo;
use App\Providers\Filament\Concerns\ConfiguresDemoPanel;
use Filament\Panel;
use Filament\PanelProvider;
use SolutionForest\FilamentSimpleLightBox\SimpleLightBoxPlugin;

class LightBoxPanelProvider extends PanelProvider
{
    use ConfiguresDemoPanel;

    public function panel(Panel $panel): Panel
    {
        $key = PluginInfo::SIMPLE_LIGHTBOX;
        $id = PluginInfo::panelId($key);

        return $this->configureDemoPanel($panel, $key)
            ->id($id)
            ->path($id)
            ->plugin(SimpleLightBoxPlugin::make())
            ->resources([
                ProductCategoryResource::class,
            ])
            ->widgets([])
            ->homeUrl(fn (): string => ProductCategoryResource::getUrl(panel: $id));
    }
}
