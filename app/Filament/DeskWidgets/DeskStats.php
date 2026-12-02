<?php

namespace App\Filament\DeskWidgets;

use App\Models\PipelineDeal;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Pipeline', (string) PipelineDeal::query()->count())
                ->description('Pipelane records')
                ->color('primary'),
        ];
    }
}
