<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('pendaftaran', function (Blueprint $table) {
            $table->string('surat_pengantar')->nullable()->after('status');
            $table->string('proposal_magang')->nullable()->after('surat_pengantar');
            $table->string('cv')->nullable()->after('proposal_magang');
            $table->string('khs_terakhir')->nullable()->after('cv');
            $table->timestamp('document_verified_at')->nullable()->after('khs_terakhir');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pendaftaran', function (Blueprint $table) {
            $table->dropColumn(['surat_pengantar', 'proposal_magang', 'cv', 'khs_terakhir', 'document_verified_at']);
        });
    }
};
