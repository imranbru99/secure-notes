<?php

namespace App\Filament\DeskWidgets;

use App\Models\SecureNote;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Locked', (string) SecureNote::query()->count())
                ->description('Locknote records')
                ->color('primary'),
        ];
    }
}
