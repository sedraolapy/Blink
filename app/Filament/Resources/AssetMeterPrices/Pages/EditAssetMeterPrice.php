<?php

namespace App\Filament\Resources\AssetMeterPrices\Pages;

use App\Filament\Resources\AssetMeterPrices\AssetMeterPriceResource;
use App\Models\AssetMeterPrice;
use App\Models\ExternalAsset;
use App\Models\LedScreen;
use Filament\Resources\Pages\EditRecord;

class EditAssetMeterPrice extends EditRecord
{
    protected static string $resource = AssetMeterPriceResource::class;

    protected function afterSave(): void
    {
        $record = $this->record;

        if ($record->type === 'independent_led_screen') {
            LedScreen::query()
                ->whereNull('network_id')
                ->get()
                ->each(function (LedScreen $screen) use ($record) {
                    $this->updateAssetPrice($screen, $record);
                });

            return;
        }

        ExternalAsset::query()
            ->where('type', $record->type)
            ->get()
            ->each(function (ExternalAsset $asset) use ($record) {
                $this->updateAssetPrice($asset, $record);
            });
    }

    private function updateAssetPrice(
        ExternalAsset|LedScreen $asset,
        AssetMeterPrice $record
    ): void {
        $localRate = (float) $record->local_price_per_meter;
        $foreignRate = (float) $record->foreign_price_per_meter;

        $area = (float) $asset->width * (float) $asset->height;

        $asset->local_price_per_meter = $localRate;
        $asset->foreign_price_per_meter = $foreignRate;

        $asset->local_price = round($area * $localRate, 2);
        $asset->foreign_price = round($area * $foreignRate, 2);

        $asset->save();
    }
}
