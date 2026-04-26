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
    Schema::create('courriers_arrive', function (Blueprint $table) {
        $table->id();
        $table->string('reference')->unique();
        $table->string('objet');
        $table->string('expediteur');
        $table->date('date_arrivee');
        $table->enum('priorite', ['normal', 'urgent', 'confidentiel'])
              ->default('normal');
        $table->enum('statut', ['nouveau', 'lu', 'traite'])
              ->default('nouveau');
        $table->string('fichier')->nullable();
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('courriers_arrive');
    }
};
