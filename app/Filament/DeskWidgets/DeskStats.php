<?php

namespace App\Filament\DeskWidgets;

use App\Models\Campaign;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Campaigns', (string) Campaign::query()->count())
                ->description('Campaignlog records')
                ->color('primary'),
        ];
    }
}
