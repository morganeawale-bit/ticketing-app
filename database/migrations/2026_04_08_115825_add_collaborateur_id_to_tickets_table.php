<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('tickets', function (Blueprint $table) {
            $table->foreignId('collaborateur_id')->nullable()->constrained('users')->nullOnDelete();
            $table->text('note_refus_collab')->nullable();
            $table->string('statut_collab', 50)->nullable(); // 'accepte' ou 'refuse'
        });
    }
    public function down(): void {
        Schema::table('tickets', function (Blueprint $table) {
            $table->dropForeign(['collaborateur_id']);
            $table->dropColumn(['collaborateur_id', 'note_refus_collab', 'statut_collab']);
        });
    }
};