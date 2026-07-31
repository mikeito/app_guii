<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEquipementsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::disableForeignKeyConstraints();
        Schema::create('equipements', function (Blueprint $table) {
            $table->increments('id_equip');
            $table->string('num_e', 25);
            $table->string('num_d', 25);
            $table->string('nom_com', 75);
            $table->integer('code_dou');
            $table->string('libelle_dou', 75);
            $table->integer('quantite');
            $table->integer('unite');
            $table->integer('prix_unit');
            $table->integer('mont_dev');
            $table->string('origine', 75);
            $table->timestamps();
            });
        Schema::enableForeignKeyConstraints();
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('equipements');
    }
}
