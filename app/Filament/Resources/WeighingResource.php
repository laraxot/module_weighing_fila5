<?php

declare(strict_types=1);

namespace Modules\Weighing\Filament\Resources;

use Filament\Resources\RelationManagers\RelationManager;
use Illuminate\Database\Eloquent\Model;
use Modules\Weighing\Filament\Resources\WeighingResource\Pages\ListWeighings;
use Modules\Weighing\Filament\Resources\WeighingResource\Pages\ViewWeighing;
use Modules\Weighing\Models\Weighing;
use Modules\Xot\Filament\Resources\XotBaseResource;

/**
 * Ticket di pesata: niente create/edit generici, i ticket si aprono, chiudono e annullano solo con
 * le header actions che chiamano le Actions di dominio (numero ticket, lock, calcolo netto).
 */
class WeighingResource extends XotBaseResource
{
    protected static ?string $model = Weighing::class;

    /**
     * Ricerca globale per numero del ticket o per targa di automezzo e rimorchio.
     */
    protected static ?string $recordTitleAttribute = 'ticket_number';

    /**
     * @return list<string>
     */
    #[\Override]
    public static function getGloballySearchableAttributes(): array
    {
        return ['ticket_number', 'vehicle_plate', 'trailer_plate'];
    }

    /**
     * @return array<string, string>
     */
    #[\Override]
    public static function getGlobalSearchResultDetails(Model $record): array
    {
        if (! $record instanceof Weighing) {
            return [];
        }

        return static::globalSearchDetails([
            'vehicle_plate' => $record->vehicle_plate,
            'direction' => $record->direction,
            'status' => $record->status,
        ]);
    }

    /**
     * @return array<string, class-string<RelationManager>>
     */
    #[\Override]
    public static function getRelations(): array
    {
        return [];
    }

    #[\Override]
    public static function getPages(): array
    {
        return [
            'index' => ListWeighings::route('/'),
            'view' => ViewWeighing::route('/{record}'),
        ];
    }
}
