<?php

namespace App\Filament\Resources\ExternalAssets\Pages;

use App\Filament\Resources\AssetMeterPrices\AssetMeterPriceResource;
use App\Filament\Resources\ExternalAssets\ExternalAssetResource;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListExternalAssets extends ListRecords
{
    protected static string $resource = ExternalAssetResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),

            Action::make('manage_meter_prices')
                ->label(__('filament/admin/asset_meter_price_resource.actions.manage_meter_prices'))
                ->icon('heroicon-o-banknotes')
                ->url(AssetMeterPriceResource::getUrl('index')),
        ];
    }

    public function getTitle(): string
    {
        return __('filament/admin/list_external_assets.title');
    }

    public static function getNavigationLabel(): string
    {
        return __('filament/admin/list_external_assets.title');
    }
}
