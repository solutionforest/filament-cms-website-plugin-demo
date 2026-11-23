<?php

namespace App\Providers\Filament;

use App\Filament\Clusters\NestableTreePlugin\Pages\BasicTreePage;
use App\Support\PluginInfo;
use App\Providers\Filament\Concerns\ConfiguresDemoPanel;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Widgets\AccountWidget;

class NestableTreePanelProvider extends PanelProvider
{
    use ConfiguresDemoPanel;

    public function panel(Panel $panel): Panel
    {
        $key = PluginInfo::NESTABLE_TREE;
        $id = PluginInfo::panelId($key);

        return $this->configureDemoPanel($panel, $key)
            ->id($id)
            ->path($id)
            ->discoverPages(in: app_path('Filament/Clusters/NestableTreePlugin/Pages'), for: 'App\\Filament\\Clusters\\NestableTreePlugin\\Pages')
            ->widgets([])
            ->homeUrl(fn (): string => BasicTreePage::getUrl(panel: $id));
    }
}
