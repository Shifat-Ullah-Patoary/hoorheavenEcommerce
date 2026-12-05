<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            $table->unsignedTinyInteger('delivery_option_mode')->default(1)->after('delivery_charge');
            $table->string('delivery_option_1_name', 120)->default('Standard Delivery')->after('delivery_option_mode');
            $table->decimal('delivery_option_1_charge', 10, 2)->default(0)->after('delivery_option_1_name');
            $table->string('delivery_option_2_name', 120)->nullable()->after('delivery_option_1_charge');
            $table->decimal('delivery_option_2_charge', 10, 2)->nullable()->after('delivery_option_2_name');
        });

        DB::table('site_settings')->orderBy('id')->each(function (object $settings): void {
            DB::table('site_settings')
                ->where('id', $settings->id)
                ->update([
                    'delivery_option_mode' => 1,
                    'delivery_option_1_name' => 'Standard Delivery',
                    'delivery_option_1_charge' => (float) ($settings->delivery_charge ?? 0),
                    'delivery_option_2_name' => null,
                    'delivery_option_2_charge' => null,
                ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            $table->dropColumn([
                'delivery_option_mode',
                'delivery_option_1_name',
                'delivery_option_1_charge',
                'delivery_option_2_name',
                'delivery_option_2_charge',
            ]);
        });
    }
};
