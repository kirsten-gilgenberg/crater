<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AddGeneratedConversionsToMediaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * spatie/laravel-medialibrary 9+ requires this column on the media table.
     *
     * @return void
     */
    public function up()
    {
        if (Schema::hasColumn('media', 'generated_conversions')) {
            return;
        }

        Schema::table('media', function (Blueprint $table) {
            $table->json('generated_conversions')->nullable();
        });

        // Backfill in id-ranged batches so large media tables are not locked by a single UPDATE.
        DB::table('media')
            ->whereNull('generated_conversions')
            ->chunkById(1000, function ($rows) {
                DB::table('media')
                    ->whereIn('id', $rows->pluck('id'))
                    ->update(['generated_conversions' => '[]']);
            });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('media', function (Blueprint $table) {
            $table->dropColumn('generated_conversions');
        });
    }
}
