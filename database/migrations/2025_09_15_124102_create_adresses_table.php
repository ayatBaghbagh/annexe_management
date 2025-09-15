<?php
// database/migrations/XXXX_XX_XX_XXXXXX_create_adresses_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAdressesTable extends Migration
{
    public function up()
    {
        Schema::create('adresses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('citoyen_id')->constrained()->onDelete('cascade');
            $table->string('rue')->nullable();
            $table->string('bloc')->nullable();
            $table->string('etage')->nullable();
            $table->string('arrondissement');
            $table->string('numero');
            $table->string('immeuble')->nullable();
            $table->string('district_urbain')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down()
    {
        Schema::dropIfExists('adresses');
    }
}