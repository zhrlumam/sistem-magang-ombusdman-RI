<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Drop foreign key in pendaftaran table and drop the column
        if (Schema::hasColumn('pendaftaran', 'divisi_id')) {
            try {
                Schema::table('pendaftaran', function (Blueprint $table) {
                    $table->dropForeign('pendaftaran_ibfk_3');
                });
            } catch (\Exception $e) {
                // Ignore if it fails or constraint name is different
            }
            
            Schema::table('pendaftaran', function (Blueprint $table) {
                $table->dropColumn('divisi_id');
            });
        }

        // 2. Drop the kuota table
        Schema::dropIfExists('kuota');

        // 3. Drop the divisi table
        Schema::dropIfExists('divisi');

        // 4. Add total_kuota and kuota_terisi to periode table
        if (!Schema::hasColumn('periode', 'total_kuota')) {
            Schema::table('periode', function (Blueprint $table) {
                $table->integer('total_kuota')->default(0)->after('status_aktif');
                $table->integer('kuota_terisi')->default(0)->after('total_kuota');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
