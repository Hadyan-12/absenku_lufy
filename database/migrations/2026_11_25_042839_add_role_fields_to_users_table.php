<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'nis')) {
                $table->string('nis', 50)->unique()->after('id');
            }
            if (!Schema::hasColumn('users', 'kelas')) {
                $table->string('kelas', 50)->default('XII RPL 1')->after('name');
            }
            if (!Schema::hasColumn('users', 'no_hp_ortu')) {
                $table->string('no_hp_ortu', 100)->nullable()->after('kelas');
            }
            if (!Schema::hasColumn('users', 'role')) {
                $table->enum('role', ['siswa', 'admin'])->default('siswa')->after('password');
            }
        }); 
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['nis', 'kelas', 'no_hp_ortu', 'role']);
        });
    }
};