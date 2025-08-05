<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateIndividualsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('individuals', function (Blueprint $table) {
            $table->string('first_name', 150)->nullable();
            $table->string('second_name', 150)->nullable();
            $table->string('email_id', 150)->primary();
            $table->string('login_password', 200);
            $table->string('birth_date', 150)->nullable();
            $table->string('zip_code', 50)->nullable();
            $table->string('city_name', 100)->nullable();
            $table->string('contry_name', 100)->nullable();
            $table->string('reg_date', 150)->nullable();
            $table->string('education', 150)->nullable();
            $table->string('mostrecent', 500)->nullable();
            $table->string('student', 150)->nullable();
            $table->string('profile_picture',150)->nullable();
            $table->string('cv', 200)->nullable();
            $table->string('interview_video_path', 150)->nullable();   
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
        Schema::dropIfExists('individuals');
    }
}
