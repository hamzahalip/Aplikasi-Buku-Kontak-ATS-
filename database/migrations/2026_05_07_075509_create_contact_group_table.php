<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('contact_group', function (Blueprint $table) {
        $table->id();
        // Menghubungkan ke tabel contacts
        $table->foreignId('contact_id')->constrained()->onDelete('cascade');
        // Menghubungkan ke tabel groups
        $table->foreignId('group_id')->constrained()->onDelete('cascade');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contact_group');
    }
};
