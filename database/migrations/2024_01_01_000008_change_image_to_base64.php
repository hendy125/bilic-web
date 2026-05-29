<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // programs: ubah image dari string ke longText untuk base64
        Schema::table('programs', function (Blueprint $table) {
            $table->longText('image')->nullable()->change();
        });

        // activities: ubah image dari string ke longText untuk base64
        Schema::table('activities', function (Blueprint $table) {
            $table->longText('image')->nullable()->change();
        });

        // site_settings sudah longText, tidak perlu diubah
    }

    public function down(): void
    {
        Schema::table('programs', function (Blueprint $table) {
            $table->string('image')->nullable()->change();
        });
        Schema::table('activities', function (Blueprint $table) {
            $table->string('image')->nullable()->change();
        });
    }
};
