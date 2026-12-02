<?php

namespace App\Filament\DeskWidgets;

use App\Models\BizPulse;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Business', (string) BizPulse::query()->count())
                ->description('Bizpulse records')
                ->color('primary'),
        ];
    }
}
