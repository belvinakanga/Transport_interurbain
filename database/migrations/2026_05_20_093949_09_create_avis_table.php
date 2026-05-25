<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration
{
    public function up()
    {
        Schema::create('avis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('voyageur_id')->constrained('voyageurs')->onDelete('cascade');
            $table->foreignId('trajet_id')->constrained()->onDelete('cascade');
            $table->integer('note');
            $table->text('commentaire');
            $table->date('date_avis');
            $table->timestamps();
        });
    }
    public function down() { Schema::dropIfExists('avis'); }
};