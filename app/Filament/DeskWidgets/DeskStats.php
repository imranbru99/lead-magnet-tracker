<?php

namespace App\Filament\DeskWidgets;

use App\Models\LeadMagnet;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Magnets', (string) LeadMagnet::query()->count())
                ->description('Magnetlog records')
                ->color('primary'),
        ];
    }
}
