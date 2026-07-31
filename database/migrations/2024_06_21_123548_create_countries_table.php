<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCountriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('countries', function (Blueprint $table) {
            $table->increments('idcountry');
            $table->text('labelfr');
            $table->text('labeleng');
            $table->string('code', 10)->nullable();
            $table->string('phonecode', 10);
            $table->integer('currency')->nullable();
            $table->string('iso', 5)->nullable();
            $table->string('iso3', 5)->nullable();
            $table->decimal('tax_rate', 65, 2)->default(0.00);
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
        Schema::dropIfExists('countries');
    }
}
