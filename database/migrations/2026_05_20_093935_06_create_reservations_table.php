<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration
{
    public function up()
    {
        Schema::create('reservations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('voyageur_id')->constrained('voyageurs')->onDelete('cascade');
            $table->foreignId('trajet_id')->constrained()->onDelete('cascade');
            $table->date('date_reservation');
            $table->string('statut_reservation');
            $table->integer('nombre_places');
            $table->string('mode_operation');
            $table->timestamps();
        });
    }
    public function down() { Schema::dropIfExists('reservations'); }
};