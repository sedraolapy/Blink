
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('external_assets', function (Blueprint $table) {
            $table->decimal('local_price_per_meter', 12, 2)->after('height');
            $table->decimal('foreign_price_per_meter', 12, 2)->after('local_price_per_meter');
        });

        Schema::table('led_screens', function (Blueprint $table) {
            $table->decimal('local_price_per_meter', 12, 2)
                ->nullable()
                ->after('height');

            $table->decimal('foreign_price_per_meter', 12, 2)
                ->nullable()
                ->after('local_price_per_meter');
        });
    }

    public function down(): void
    {
        Schema::table('external_assets', function (Blueprint $table) {
            $table->dropColumn([
                'local_price_per_meter',
                'foreign_price_per_meter',
            ]);
        });

        Schema::table('led_screens', function (Blueprint $table) {
            $table->dropColumn([
                'local_price_per_meter',
                'foreign_price_per_meter',
            ]);
        });
    }
};
