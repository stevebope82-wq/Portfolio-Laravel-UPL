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
    Schema::create('projects', function (Blueprint $table) {
        $table->id();
        $table->string('title');         // Titre (ex: Applications Web)
        $table->string('technologies');  // (ex: PHP, Laravel)
        $table->text('description');     // Description
        $table->string('icon');          // Icône (ex: fa-globe)
        $table->boolean('is_special')->default(false); // Pour ton projet phare
        $table->timestamps();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
