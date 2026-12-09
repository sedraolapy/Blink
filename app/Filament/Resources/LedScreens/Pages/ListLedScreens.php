<?php

namespace App\Filament\Resources\LedScreens\Pages;

use App\Filament\Resources\AssetMeterPrices\AssetMeterPriceResource;
use App\Filament\Resources\LedNetworks\LedNetworkResource;
use App\Filament\Resources\LedScreens\LedScreenResource;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListLedScreens extends ListRecords
{
    protected static string $resource = LedScreenResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('manage_networks')
                ->label(__('filament/admin/list_led_screens.manage_networks'))
                ->icon('heroicon-o-rectangle-group')
                ->url(LedNetworkResource::getUrl('index')),

            Action::make('manage_meter_prices')
                ->label(__('filament/admin/asset_meter_price_resource.actions.manage_meter_prices'))
                ->icon('heroicon-o-banknotes')
                ->url(AssetMeterPriceResource::getUrl('index')),

            CreateAction::make(),
        ];
    }

    public function getTitle(): string
    {
        return __('filament/admin/list_led_screens.title');
    }

    public static function getNavigationLabel(): string
    {
        return __('filament/admin/list_led_screens.title');
    }
}
