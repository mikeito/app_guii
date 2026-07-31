<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateControlesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('controles', function (Blueprint $table) {
            $table->increments('id_cont');
            $table->string('num_c', 25);
            $table->string('num_p', 25);
            $table->string('libelle', 75);
            $table->date('date_fr');
            $table->date('date_to');
            $table->date('dat_eff');
            $table->string('note', 100);
            $table->text('fichier_c');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('controles');
    }
}
