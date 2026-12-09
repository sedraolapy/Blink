
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('asset_meter_prices', function (Blueprint $table) {
            $table->id();
            $table->string('type')->unique();
            $table->decimal('local_price_per_meter', 12, 2)->default(0);
            $table->decimal('foreign_price_per_meter', 12, 2)->default(0);
            $table->timestamps();
        });

        $now = now();

        DB::table('asset_meter_prices')->insert([
            [
                'type' => 'unipole',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'type' => 'bridge',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'type' => 'tunnel',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'type' => 'mural',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'type' => 'rooftop',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'type' => 'independent_led_screen',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('asset_meter_prices');
    }
};
