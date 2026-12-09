<?php

namespace App\Filament\Resources\AssetMeterPrices\Tables;

use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class AssetMeterPricesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('type')
                    ->label(__('filament/admin/asset_meter_price_resource.fields.type'))
                    ->formatStateUsing(
                        fn ($state) => __("enums.asset_meter_price_types.{$state}")
                    )
                    ->searchable(),

                TextColumn::make('local_price_per_meter')
                    ->label(__('filament/admin/asset_meter_price_resource.fields.local_price_per_meter'))
                    ->numeric(decimalPlaces: 2)
                    ->sortable(),

                TextColumn::make('foreign_price_per_meter')
                    ->label(__('filament/admin/asset_meter_price_resource.fields.foreign_price_per_meter'))
                    ->numeric(decimalPlaces: 2)
                    ->sortable(),
            ])
            ->recordActions([
                EditAction::make()
                    ->label(__('filament/admin/asset_meter_price_resource.actions.edit')),
            ]);
    }
}
