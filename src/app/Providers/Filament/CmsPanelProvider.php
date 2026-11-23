<?php

namespace App\Providers\Filament;

use App\Support\PluginInfo;
use SolutionForest\FilamentCms\FilamentCmsPlugin;
use App\Providers\Filament\Concerns\ConfiguresDemoPanel;
use Filament\Panel;
use Filament\PanelProvider;
use LaraZeus\SpatieTranslatable\SpatieTranslatablePlugin;

class CmsPanelProvider extends PanelProvider
{
    use ConfiguresDemoPanel;

    public function panel(Panel $panel): Panel
    {
        $key = PluginInfo::CMS_WEBSITE_PLUGIN;
        $id = PluginInfo::panelId($key);

        return $this->configureDemoPanel($panel, $key)
            ->id($id)
            ->path($id)
            ->plugin(SpatieTranslatablePlugin::make()->defaultLocales(config('filament-cms.locales')))
            ->plugin(FilamentCmsPlugin::make())
            ->resources([])
            ->pages([])
            ->widgets([]);
    }
}
