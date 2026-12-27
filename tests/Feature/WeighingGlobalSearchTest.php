<?php

declare(strict_types=1);

use Illuminate\Support\Str;
use Modules\Weighing\Enums\WeighingStatusEnum;
use Modules\Weighing\Filament\Resources\WeighingResource;
use Modules\Weighing\Models\Weighing;
use Modules\Weighing\Tests\TestCase;
use Modules\Xot\Tests\Support\GlobalSearchProbe;

uses(TestCase::class);

/*
 * Ricerca globale delle pesate: numero del ticket e targhe, con verso e stato nei dettagli.
 * Vedi Modules/Xot/docs/wiki/filament-panel-features.md (Ricerca globale).
 */

beforeEach(function (): void {
    app()->setLocale('it');
});

it('finds a weighing by ticket number and by plate, with translated details', function (): void {
    $suffix = Str::upper(Str::random(6));
    $weighing = Weighing::factory()->create([
        'ticket_number' => 'W-TEST-'.$suffix,
        'vehicle_plate' => 'AB'.$suffix,
        'trailer_plate' => 'RM'.$suffix,
        'status' => WeighingStatusEnum::OPEN,
    ]);
    Weighing::factory()->create(['ticket_number' => 'W-OTHER-'.Str::upper(Str::random(6))]);

    foreach (['W-TEST-'.$suffix, 'AB'.$suffix, 'RM'.$suffix] as $term) {
        $results = GlobalSearchProbe::search(WeighingResource::class, 'weighing::admin', $term);

        expect($results)->toHaveCount(1)
            ->and($results[0]->title)->toBe($weighing->ticket_number)
            ->and($results[0]->url)->toContain('/weighings/'.$weighing->id)
            ->and($results[0]->details)->toMatchArray(['Targa' => 'AB'.$suffix, 'Stato' => WeighingStatusEnum::OPEN->getLabel()]);
    }
});

it('does not search weighings for a user who cannot list them', function (): void {
    $weighing = Weighing::factory()->create();

    expect(GlobalSearchProbe::search(WeighingResource::class, 'weighing::admin', $weighing->ticket_number, ['view']))->toBe([]);
});
