<?php

namespace App\Filament\Resources\AssetMeterPrices\Pages;

use App\Filament\Resources\AssetMeterPrices\AssetMeterPriceResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewAssetMeterPrice extends ViewRecord
{
    protected static string $resource = AssetMeterPriceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
