<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::disableForeignKeyConstraints();
        Schema::create('users', function (Blueprint $table) {
            $table->increments('iduser');
            $table->string('username');
            $table->string('email')->unique();
            $table->string('password');
            $table->integer('privilege');
            $table->integer('employee')->nullable();
            $table->integer('promotor')->nullable();
            $table->integer('login_no')->nullable();
            $table->date('first_login')->nullable();
            $table->enum('login_status', ['F', 'B']);
            $table->timestamp('email_verified_at')->nullable();
            $table->rememberToken();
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
        Schema::dropIfExists('users');
    }
}
