<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
 
return new class extends Migration {
    public function up(): void {
        Schema::create('projets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_id')->constrained('clients')->cascadeOnDelete();
            $table->string('ref', 50);
            $table->string('nom', 150);
            $table->text('description')->nullable();
            $table->string('collaborateur_nom', 120)->nullable();
            $table->decimal('heures_total', 6, 2)->default(0);
            $table->decimal('heures_consomme', 6, 2)->default(0);
            $table->decimal('taux_horaire', 8, 2)->default(0);
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('projets'); }
};