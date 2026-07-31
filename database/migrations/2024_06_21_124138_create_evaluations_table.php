<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEvaluationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::disableForeignKeyConstraints();
        Schema::create('evals', function (Blueprint $table) {
            $table->increments('id_eval');
            $table->string('num_ev', 25);
            $table->string('num_p', 25);
            $table->string('libelle', 75);
            $table->date('date_fr');
            $table->date('date_to');
            $table->date('dat_eff');
            $table->integer('note');
            $table->integer('fichier_ev');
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
        Schema::dropIfExists('evals');
    }
}
