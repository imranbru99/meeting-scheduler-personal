<?php

namespace App\Filament\DeskWidgets;

use App\Models\PersonalMeet;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Meets', (string) PersonalMeet::query()->count())
                ->description('Meetme records')
                ->color('primary'),
        ];
    }
}
