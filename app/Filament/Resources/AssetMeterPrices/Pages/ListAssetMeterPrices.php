<?php

namespace App\Filament\Resources\AssetMeterPrices\Pages;

use App\Filament\Resources\AssetMeterPrices\AssetMeterPriceResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListAssetMeterPrices extends ListRecords
{
    protected static string $resource = AssetMeterPriceResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
