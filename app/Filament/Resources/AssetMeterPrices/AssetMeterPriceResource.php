<?php

namespace App\Filament\Resources\AssetMeterPrices;

use App\Filament\Resources\AssetMeterPrices\Pages\EditAssetMeterPrice;
use App\Filament\Resources\AssetMeterPrices\Pages\ListAssetMeterPrices;
use App\Filament\Resources\AssetMeterPrices\Schemas\AssetMeterPriceForm;
use App\Filament\Resources\AssetMeterPrices\Tables\AssetMeterPricesTable;
use App\Models\AssetMeterPrice;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;

class AssetMeterPriceResource extends Resource
{
    protected static ?string $model = AssetMeterPrice::class;

    protected static bool $shouldRegisterNavigation = false;

    protected static ?string $recordTitleAttribute = 'type';

    public static function getNavigationLabel(): string
    {
        return __('filament/admin/asset_meter_price_resource.navigation_label');
    }

    public static function getModelLabel(): string
    {
        return __('filament/admin/asset_meter_price_resource.singular_label');
    }

    public static function getPluralModelLabel(): string
    {
        return __('filament/admin/asset_meter_price_resource.plural_label');
    }

    public static function form(Schema $schema): Schema
    {
        return AssetMeterPriceForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return AssetMeterPricesTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListAssetMeterPrices::route('/'),
            'edit' => EditAssetMeterPrice::route('/{record}/edit'),
        ];
    }
}
