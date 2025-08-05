<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOrganisationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('organisations', function (Blueprint $table) {
            $table->string('email_id', 150)->primary();
            $table->string('login_password', 150);
            $table->string('first_name', 150)->nullable();
            $table->string('second_name', 150)->nullable();
            $table->string('birth_date', 100)->nullable();
            $table->string('city_name', 150)->nullable();
            $table->string('country_name', 150)->nullable();
            $table->string('phone_number', 150)->nullable();
            $table->string('company_website', 600)->nullable();
            $table->string('organization_email', 150)->nullable();
            $table->string('civic_adress', 150)->nullable();
            $table->string('city_company', 150)->nullable();
            $table->string('organization_reg_date', 150)->nullable();
            $table->string('org_structure', 150)->nullable();
            $table->string('country_org', 150)->nullable();
            $table->string('personal_email', 150)->nullable();
            $table->string('profile_picture', 150)->nullable();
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
        Schema::dropIfExists('organisations');
    }
}
