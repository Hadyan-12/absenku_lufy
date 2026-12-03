<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'gender')) {
                $table->string('gender', 20)->nullable()->after('name');
            }
            if (!Schema::hasColumn('users', 'negara_wilayah')) {
                $table->string('negara_wilayah', 120)->nullable()->after('gender');
            }
            if (!Schema::hasColumn('users', 'foto_profil')) {
                $table->string('foto_profil')->nullable()->after('negara_wilayah');
            }
            if (!Schema::hasColumn('users', 'pin_keamanan')) {
                $table->string('pin_keamanan')->nullable()->after('password');
            }
            if (!Schema::hasColumn('users', 'pin_aktif')) {
                $table->boolean('pin_aktif')->default(false)->after('pin_keamanan');
            }
            if (!Schema::hasColumn('users', 'fingerprint_aktif')) {
                $table->boolean('fingerprint_aktif')->default(false)->after('pin_aktif');
            }
            if (!Schema::hasColumn('users', 'webauthn_credential_id')) {
                $table->text('webauthn_credential_id')->nullable()->after('fingerprint_aktif');
            }
            if (!Schema::hasColumn('users', 'bahasa')) {
                $table->string('bahasa', 5)->default('id')->after('webauthn_credential_id');
            }
            if (!Schema::hasColumn('users', 'dark_mode')) {
                $table->boolean('dark_mode')->default(false)->after('bahasa');
            }
            if (!Schema::hasColumn('users', 'chat_auto_delete_24h')) {
                $table->boolean('chat_auto_delete_24h')->default(false)->after('dark_mode');
            }
            if (!Schema::hasColumn('users', 'chat_wallpaper')) {
                $table->text('chat_wallpaper')->nullable()->after('chat_auto_delete_24h');
            }
        });

        if (!Schema::hasTable('pesan_chats')) {
            Schema::create('pesan_chats', function (Blueprint $table) {
                $table->id();
                $table->foreignId('pengirim_id')->constrained('users')->cascadeOnDelete();
                $table->foreignId('penerima_id')->constrained('users')->cascadeOnDelete();
                $table->string('tipe', 20)->default('text'); // text, voice, image, location
                $table->text('isi_pesan')->nullable();
                $table->string('file_media')->nullable();
                $table->string('durasi_audio', 15)->nullable();
                $table->boolean('is_edited')->default(false);
                $table->timestamp('dibaca_at')->nullable();
                $table->timestamp('expires_at')->nullable();
                $table->timestamps();

                $table->index(['pengirim_id', 'penerima_id']);
                $table->index('expires_at');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('pesan_chats');

        Schema::table('users', function (Blueprint $table) {
            $cols = [
                'gender', 'negara_wilayah', 'foto_profil',
                'pin_keamanan', 'pin_aktif', 'fingerprint_aktif',
                'webauthn_credential_id', 'bahasa', 'dark_mode',
                'chat_auto_delete_24h', 'chat_wallpaper'
            ];
            foreach ($cols as $col) {
                if (Schema::hasColumn('users', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};