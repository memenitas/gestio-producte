<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Executa les migracions per crear la taula 'productes' a la base de dades.
     */
    public function up(): void
    {
        Schema::create('productes', function (Blueprint $table) {
            $table->id();
            $table->string('nom');                        // Nom del producte
            $table->text('descripcio')->nullable();       // Descripció detallada (opcional)
            $table->decimal('preu', 8, 2);                // Preu amb dos decimals (ex: 19.99)
            $table->integer('estoc')->default(0);         // Quantitat disponible en estoc
            $table->boolean('visible')->default(true);    // Control de visibilitat al catàleg (Pas 5)
            $table->timestamps();                         // Camps created_at i updated_at
        });
    }

    /**
     * Reverteix les migracions eliminant la taula 'productes'.
     */
    public function down(): void
    {
        Schema::dropIfExists('productes');
    }
};
