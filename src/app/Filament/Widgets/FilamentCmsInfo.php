<?php

namespace App\Filament\Widgets;

use Composer\InstalledVersions;
use Filament\Widgets\Widget;

class FilamentCmsInfo extends Widget
{
    protected string $view = 'filament.widgets.filament-cms-info';

    protected int | string | array $columnSpan = 'full';

    protected static ?int $sort = 1;
}
