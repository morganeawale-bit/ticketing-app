<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void {
        Schema::table('users', function (Blueprint $table) {
        $table->string('entreprise_demandee')->nullable();
        $table->boolean('compte_valide')->default(false);
        });
    }

    public function down(): void {
        Schema::table('users', function (Blueprint $table) {
        $table->dropColumn(['entreprise_demandee', 'compte_valide']);
        });
    }
};
