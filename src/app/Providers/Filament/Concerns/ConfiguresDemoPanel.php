<?php

namespace App\Providers\Filament\Concerns;

use App\Filament\Pages\Auth\Login;
use App\Filament\Widgets\FilamentCmsInfo;
use App\Support\PluginInfo;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Enums\UserMenuPosition;
use Filament\Facades\Filament;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Panel;
use Filament\Resources\Pages\PageRegistration;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\Callout;
use Filament\Support\Enums\Width;
use Filament\Support\Icons\Heroicon;
use Filament\View\PanelsRenderHook;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\AuthenticateSession;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\Facades\Blade;
use Illuminate\View\Middleware\ShareErrorsFromSession;

trait ConfiguresDemoPanel
{
    /**
     * @return list<array{id: string, label: string, sort: int, icon: Heroicon}>
     */
    protected function pluginPanels(): array
    {
        return array_reduce([
            PluginInfo::CMS_WEBSITE_PLUGIN,
            PluginInfo::TREE,
            PluginInfo::NESTABLE_TREE,
            PluginInfo::TAB_PLUGIN,
            PluginInfo::SIMPLE_LIGHTBOX,
            PluginInfo::SIMPLE_CONTACT_FORM,
            PluginInfo::FLOW_BUILDER,
            PluginInfo::UNSAVED_CHANGES_BAR,
        ], function (array $carry, string $name) {
            $startSort = 9;

            $carry[$name] = [
                'id' => PluginInfo::panelId($name),
                'label' => PluginInfo::displayName($name),
                'sort' => $startSort + count($carry),
                'icon' => Heroicon::OutlinedSquares2x2,
            ];

            return $carry;
        }, []);
    }

    protected function configureDemoPanel(Panel $panel, ?string $pluginName = null): Panel
    {
        return $panel
            ->brandName(function () use ($pluginName) {
                if (empty($pluginName)) {
                    return null;
                }

                $html = '<span>'.PluginInfo::displayName($pluginName).'</span>';
                $pluginVersion = PluginInfo::installedVersion($pluginName);

                if (filled($pluginVersion)) {
                    $html .= Action::make('pluginVersion')
                        ->label($pluginVersion)
                        ->size('sm')
                        ->color('gray')
                        ->badge()
                        ->url(PluginInfo::filamentPluginUrl($pluginName), true)
                        ->extraAttributes(['style' => 'margin-left: 4px; '])
                        ->tooltip('Version')
                        ->toHtml();
                }

                return str($html)->toHtmlString();
            })
            ->login(Login::class)
            ->darkMode(true)
            ->sidebarCollapsibleOnDesktop(true)
            ->userMenu(position: UserMenuPosition::Sidebar)
            ->sidebarWidth('17rem')
            ->globalSearch(false)
            ->colors([
                'primary' => [
                    50 => 'oklch(0.9535859816415481 0.03130588051648325 222.04905362663223)',
                    100 => 'oklch(0.8863105551093825 0.08576460744037637 217.49581653477728)',
                    200 => 'oklch(0.7830046395078504 0.1377613364905063 214.18199657343473)',
                    300 => 'oklch(0.6965155632839829 0.12268559281570707 214.41817346035484)',
                    400 => 'oklch(0.6161393961006539 0.10851927500362057 214.40184051490047)',
                    500 => 'oklch(0.5391704937032142 0.09483093761727415 214.1155319631821)',
                    600 => 'oklch(0.48510869892711816 0.08510115434095734 213.56422722104105)',
                    700 => 'oklch(0.4071486679163539 0.07204018913506141 215.30747413765823)',
                    800 => 'oklch(0.3207291331689677 0.05668188123570538 215.07857757399026)',
                    900 => 'oklch(0.22794011507993647 0.040186740694370275 214.60401891564754)',
                    950 => 'oklch(0.17532759303067164 0.030392295499926066 210.65764703957421)',
                ],
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ])
            ->viteTheme('resources/css/filament/admin/theme.css')
            ->maxContentWidth(Width::Full)
            ->renderHook(
                PanelsRenderHook::PAGE_START,
                function () {
                    return Blade::render(<<<'BLADE'
                    <x-filament::callout 
                        heading="The database will reset every hour." 
                        color="warning" 
                        icon="heroicon-o-exclamation-triangle"
                        style="margin-top: 0.75rem;" 
                    />
                    BLADE);
                }
            )
            ->renderHook(
                PanelsRenderHook::GLOBAL_SEARCH_BEFORE, 
                function () {
                    $html = $this->panelSwitcher()->toHtml();
                    $html .= Action::make('documentation')
                        ->url(PluginInfo::getDocLink(), true)
                        ->extraAttributes(['title' => 'Documentation'])
                        ->link()
                        ->color('gray')
                        ->icon(Heroicon::BookOpen)
                        ->toHtml();
                    $html .= Action::make('sourceCode')
                        ->url(PluginInfo::getDemoGithubLink(), true)
                        ->extraAttributes(['title' => 'Source Code'])
                        ->link()
                        ->color('gray')
                        ->icon(str(<<<'HTML'
                        <svg viewBox="0 0 98 96" xmlns="http://www.w3.org/2000/svg">
                            <path
                                clip-rule="evenodd"
                                fill="currentColor"
                                fill-rule="evenodd"
                                d="M48.854 0C21.839 0 0 22 0 49.217c0 21.756 13.993 40.172 33.405 46.69 2.427.49 3.316-1.059 3.316-2.362 0-1.141-.08-5.052-.08-9.127-13.59 2.934-16.42-5.867-16.42-5.867-2.184-5.704-5.42-7.17-5.42-7.17-4.448-3.015.324-3.015.324-3.015 4.934.326 7.523 5.052 7.523 5.052 4.367 7.496 11.404 5.378 14.235 4.074.404-3.178 1.699-5.378 3.074-6.6-10.839-1.141-22.243-5.378-22.243-24.283 0-5.378 1.94-9.778 5.014-13.2-.485-1.222-2.184-6.275.486-13.038 0 0 4.125-1.304 13.426 5.052a46.97 46.97 0 0 1 12.214-1.63c4.125 0 8.33.571 12.213 1.63 9.302-6.356 13.427-5.052 13.427-5.052 2.67 6.763.97 11.816.485 13.038 3.155 3.422 5.015 7.822 5.015 13.2 0 18.905-11.404 23.06-22.324 24.283 1.78 1.548 3.316 4.481 3.316 9.126 0 6.6-.08 11.897-.08 13.526 0 1.304.89 2.853 3.316 2.364 19.412-6.52 33.405-24.935 33.405-46.691C97.707 22 75.788 0 48.854 0z"
                            />
                        </svg>
                        HTML)->toHtmlString())
                        ->toHtml();

                    return $html;
                }
            );
    }

    /**
     * @return list<Action>
     */
    protected function panelSwitcherActions(): array
    {
        $currentPanelId = Filament::getCurrentPanel()?->getId();

        $actions = [
            Action::make('admin')
                ->label('Home')
                ->icon($currentPanelId === 'admin' ? Heroicon::OutlinedCheck : Heroicon::OutlinedHome)
                ->color($currentPanelId === 'admin' ? 'primary' : 'gray')
                ->url(fn () => Filament::getPanel('admin')?->getUrl()),
        ];

        foreach ($this->pluginPanels() as $plugin) {
            $isCurrent = $plugin['id'] === $currentPanelId;

            $actions[] = Action::make($plugin['id'])
                ->label($plugin['label'])
                ->icon($isCurrent ? Heroicon::OutlinedCheck : $plugin['icon'])
                ->color($isCurrent ? 'primary' : 'gray')
                ->url(fn () => Filament::getPanel($plugin['id'])?->getUrl());
        }

        return $actions;
    }

    protected function panelSwitcher(): ActionGroup
    {
        $currentPanelId = Filament::getCurrentPanel()?->getId();
        $currentLabel = 'Home';

        if (filled($currentPanelId) && $currentPanelId !== 'admin') {
            foreach ($this->pluginPanels() as $plugin) {
                if ($plugin['id'] === $currentPanelId) {
                    $currentLabel = $plugin['label'];
                    break;
                }
            }
        }

        return ActionGroup::make($this->panelSwitcherActions())
            ->label($currentLabel)
            ->icon(Heroicon::OutlinedSquares2x2)
            ->button()
            ->outlined()
            ->color('gray')
            ->size('sm')
            ->dropdownPlacement('bottom-end')
            ->tooltip('Switch panel');
    }
}
