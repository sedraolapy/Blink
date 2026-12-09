<?php

namespace App\Filament\Resources\AssetMeterPrices\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class AssetMeterPriceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('type')
                    ->label(__('filament/admin/asset_meter_price_resource.fields.type'))
                    ->formatStateUsing(
                        fn ($state) => __("enums.asset_meter_price_types.{$state}")
                    )
                    ->readOnly()
                    ->dehydrated(false),

                TextInput::make('local_price_per_meter')
                    ->label(__('filament/admin/asset_meter_price_resource.fields.local_price_per_meter'))
                    ->required()
                    ->numeric()
                    ->minValue(0)
                    ->step('0.01'),

                TextInput::make('foreign_price_per_meter')
                    ->label(__('filament/admin/asset_meter_price_resource.fields.foreign_price_per_meter'))
                    ->required()
                    ->numeric()
                    ->minValue(0)
                    ->step('0.01'),
            ]);
    }
}
