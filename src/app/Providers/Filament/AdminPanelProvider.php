<?php

namespace App\Providers\Filament;

use App\Providers\Filament\Concerns\ConfiguresDemoPanel;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Widgets\FilamentInfoWidget;
use SolutionForest\SimpleContactForm\SimpleContactFormPlugin;

class AdminPanelProvider extends PanelProvider
{
    use ConfiguresDemoPanel;

    public function panel(Panel $panel): Panel
    {
        return $this->configureDemoPanel($panel)
            ->default()
            ->id('admin')
            ->path('admin')
            ->brandName('Plugin Demo')
            // Hidden on Admin: the plugin's getPlugin() helper resolves against the default
            // panel during route registration, but Plugins nav still links to the dedicated panel.
            ->plugin(SimpleContactFormPlugin::make()->shouldRegisterNavigation(false))
            // ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            // ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
            // ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\\Filament\\Widgets')
            ->pages([
                \Filament\Pages\Dashboard::class,
            ])
            ->widgets([
                FilamentInfoWidget::class,
                \App\Filament\Widgets\FilamentCmsInfo::class,
            ]);
    }
}
