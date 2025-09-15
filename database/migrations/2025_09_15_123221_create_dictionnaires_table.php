<?php
// database/migrations/XXXX_XX_XX_XXXXXX_create_dictionnaires_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDictionnairesTable extends Migration
{
    public function up()
    {
        Schema::create('dictionnaires', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('signification');
            $table->string('type')->default('abreviation'); // abreviation, annexe, arrondissement
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down()
    {
        Schema::dropIfExists('dictionnaires');
    }
}