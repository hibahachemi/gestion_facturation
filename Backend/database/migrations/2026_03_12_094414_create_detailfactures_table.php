<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        Schema::create('detail_factures', function (Blueprint $table) {

    $table->id();

    $table->foreignId('facture_id')->constrained()->cascadeOnDelete();

    $table->foreignId('produit_id')->constrained();

    $table->integer('quantite');

    $table->decimal('prix',10,2);
    $table->integer('tva');

    $table->decimal('total',10,2);

    $table->timestamps();

});
    }

    public function down(): void
    {
        Schema::dropIfExists('detailfactures');
    }

};