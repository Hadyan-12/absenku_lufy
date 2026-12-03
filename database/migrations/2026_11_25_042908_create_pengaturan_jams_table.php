<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('pengaturan_jams', function (Blueprint $table) {
            $table->id();
            $table->string('masuk_mulai', 10)->default('06:00');
            $table->string('masuk_selesai', 10)->default('11:59');
            $table->string('pulang_mulai', 10)->default('12:00');
            $table->string('pulang_selesai', 10)->default('23:59');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengaturan_jams');
    }
};