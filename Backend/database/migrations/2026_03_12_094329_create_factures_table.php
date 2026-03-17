<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
       Schema::create('factures', function (Blueprint $table) {

    $table->id();

    $table->string('reference'); // FAC-001
    $table->foreignId('client_id')->constrained()->cascadeOnDelete();

    $table->date('date');
    $table->date('date_echeance')->nullable();

    $table->decimal('total_ht',10,2);
    $table->decimal('total_tva',10,2);
    $table->decimal('total_ttc',10,2);

    $table->string('statut')->default('non_payee');

    $table->timestamps();

});
    }

    public function down(): void
    {
        Schema::dropIfExists('factures');
    }

};