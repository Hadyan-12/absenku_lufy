<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('pengaturan_jams', function (Blueprint $table) {
            if (!Schema::hasColumn('pengaturan_jams', 'apk_buka')) {
                $table->string('apk_buka', 10)->default('06:00')->after('pulang_selesai');
            }
            if (!Schema::hasColumn('pengaturan_jams', 'apk_tutup')) {
                $table->string('apk_tutup', 10)->default('17:00')->after('apk_buka');
            }
            if (!Schema::hasColumn('pengaturan_jams', 'mode_apk')) {
                $table->enum('mode_apk', ['otomatis', 'buka', 'tutup'])->default('otomatis')->after('apk_tutup');
            }
        });

        DB::table('pengaturan_jams')->where('id', 1)->update([
            'masuk_mulai'    => '07:00',
            'masuk_selesai'  => '12:00',
            'pulang_mulai'   => '16:00',
            'pulang_selesai' => '18:00',
            'apk_buka'       => '06:00',
            'apk_tutup'      => '17:00',
            'mode_apk'       => 'otomatis',
        ]);

        Schema::table('absensis', function (Blueprint $table) {
            if (!Schema::hasColumn('absensis', 'izin_edit_status')) {
                $table->enum('izin_edit_status', ['none', 'pending', 'approved', 'rejected'])
                      ->default('none')
                      ->after('bukti_video');
            }
            if (!Schema::hasColumn('absensis', 'alasan_edit')) {
                $table->string('alasan_edit', 255)->nullable()->after('izin_edit_status');
            }
            if (!Schema::hasColumn('absensis', 'izin_edit_sampai')) {
                $table->dateTime('izin_edit_sampai')->nullable()->after('alasan_edit');
            }
        });
    }

    public function down(): void
    {
        Schema::table('pengaturan_jams', function (Blueprint $table) {
            $table->dropColumn(['apk_buka', 'apk_tutup', 'mode_apk']);
        });

        Schema::table('absensis', function (Blueprint $table) {
            $table->dropColumn(['izin_edit_status', 'alasan_edit', 'izin_edit_sampai']);
        });
    }
};