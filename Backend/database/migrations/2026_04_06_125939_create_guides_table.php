<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
       Schema::create('guides', function (Blueprint $table) {

    $table->id();

    $table->string('nom');
    $table->string('prenom');
    $table->string('deplome');
    $table->string('etude');
    $table->string('telephone');
    $table->string('ville');
    $table->foreignId('utilisateurs_id')->constrained()->cascadeOnDelete();

    $table->timestamps();

});
    }

    public function down(): void
    {
        Schema::dropIfExists('guides');
    }
};