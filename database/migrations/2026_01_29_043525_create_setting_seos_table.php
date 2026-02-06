<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void {
    Schema::create('setting_seos', function (Blueprint $table) {
        $table->id();
        $table->string('site_name'); // Tambahkan ini
        $table->string('meta_title');
        $table->text('meta_description');
        $table->string('keywords')->nullable(); // Tambahkan ini
        $table->string('favicon')->nullable(); // Tambahkan ini
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('setting_seos');
    }
};
