<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDossiersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::disableForeignKeyConstraints();
        Schema::create('dossiers', function (Blueprint $table) {
            $table->increments('id_dos');
            $table->string('num_d', 25);
            $table->string('num_p', 25);
            $table->string('titre_proj', 75);
            $table->string('dirige1', 50);
            $table->string('qualite1', 50);
            $table->string('nation1', 50);
            $table->string('dirige2', 50);
            $table->string('qualite2', 50);
            $table->string('nation2', 50);
            $table->string('dirige3', 50);
            $table->string('qualite3', 50);
            $table->string('nation3', 50);
            $table->integer('nb_emploi');
            $table->integer('ca');
            $table->integer('mt_invest');
            $table->integer('mt_bank');
            $table->integer('fond_prop');
            $table->integer('mt_equip');
            $table->integer('mt_eq_cfa');
            $table->integer('mt_fret');
            $table->integer('mt_fret_cfa');
            $table->string('conformite', 1);
            $table->string('avis_minfi', 1);
            $table->string('avis_min_m', 1);
            $table->string('avis_min_pme', 1);
            $table->text('fe_minfi');
            $table->text('fr_minfi');
            $table->text('fe_douane');
            $table->text('ftf');
            $table->text('f_releve_b');
            $table->text('f_statuts');
            $table->text('f_action');
            $table->text('f_lettre_if');
            $table->text('f_acf');
            $table->text('f_patente');
            $table->text('f_activite');
            $table->text('f_etude_m');
            $table->text('f_list_mat_p');
            $table->text('f_prod');
            $table->text('f_phase_p');
            $table->text('f_prog_inv');
            $table->text('f_organig');
            $table->text('f_chrono');
            $table->text('f_compt_exp');
            $table->text('f_rentab');
            $table->text('f_plan_am');
            $table->text('f_plan_fin');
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
        Schema::dropIfExists('dossiers');
    }
}
