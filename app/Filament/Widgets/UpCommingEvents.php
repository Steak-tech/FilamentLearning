<?php

namespace App\Filament\Widgets;

use Carbon\Traits\Week;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use App\Models\Event;

class UpCommingEvents extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make("Événements à venir", Event::whereBetween('event_date', [now(), now()->addWeeks(2)])->count())
                ->description('Nombre d\'événements à venir les deux prochaines semaines')
                ->icon('heroicon-o-calendar')
                ->color('success'),
            Stat::make("Événements cette semaine", Event::whereBetween('event_date', [now()->startOfWeek(), now()->endOfWeek()])->count())
                ->description('Nombre d\'événements prévus pour cette semaine')
                ->icon('heroicon-o-calendar')
                ->color('primary'),
             Stat::make("Événements ce mois-ci", Event::whereBetween('event_date', [now()->startOfMonth(), now()->endOfMonth()])->count())
                ->description('Nombre d\'événements prévus pour ce mois')
                ->icon('heroicon-o-calendar')
                ->color('warning'),
        ];
    }
}
