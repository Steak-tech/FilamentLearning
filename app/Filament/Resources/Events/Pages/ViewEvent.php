<?php

namespace App\Filament\Resources\Events\Pages;

use App\Filament\Resources\Events\EventResource;
use App\Filament\Resources\Events\RelationManagers\GuestsRelationManager;
use Filament\Actions\Action;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\ImageEntry; // Utiliser ImageEntry pour l'Infolist
use Filament\Resources\Pages\ViewRecord;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;

class ViewEvent extends ViewRecord
{
    protected static string $resource = EventResource::class;

    public function infolist(\Filament\Schemas\Schema $infolist): \Filament\Schemas\Schema
    {
        return $infolist
            ->schema([
                Section::make('Détails de l\'événement')
                    ->columnSpanFull()
                    ->schema([
                        ImageEntry::make('image_url') // Utilise directement le nom du champ
                        ->label('Affiche')
                            ->columnSpanFull(),

                        Grid::make(2)
                        ->schema([
                            TextEntry::make('title')->label('Nom'),
                            TextEntry::make('event_date')->label('Date')->date('F j, Y, g:i a'),
                            TextEntry::make('location')->label('Lieu'),
                            TextEntry::make('event_id')->label('ID'),
                        ]),

                        TextEntry::make('description')
                            ->label('Description')
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
