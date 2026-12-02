<?php

namespace App\Filament\DeskWidgets;

use App\Models\TagNote;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Tags', (string) TagNote::query()->count())
                ->description('Tagpage records')
                ->color('primary'),
        ];
    }
}
