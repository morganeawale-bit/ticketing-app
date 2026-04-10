<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
 
return new class extends Migration {
    public function up(): void {
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('projet_id')->constrained('projets')->cascadeOnDelete();
            $table->string('titre');
            $table->text('description')->nullable();
            $table->text('note_intervention')->nullable();
            $table->string('statut', 100);
            $table->string('priorite', 50)->nullable();
            $table->string('type_facturation', 100);
            $table->decimal('temps_estime', 6, 2)->nullable();
            $table->decimal('temps_impute', 6, 2)->default(0);
            $table->string('validation_client_statut', 50)->nullable();
            $table->text('validation_client_commentaire')->nullable();
            $table->dateTime('validation_client_date')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('tickets'); }
};