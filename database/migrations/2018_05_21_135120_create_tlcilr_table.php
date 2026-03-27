<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTlcilrTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('tlcilr')) {
            Schema::create('tlcilr', function (Blueprint $table) {
                $table->increments('id');
                $table->unsignedInteger('program_id')->nullable()->index();
                $table->unsignedInteger('participant_id')->nullable()->index();

                $table->string('age');
                $table->string('contact_address')->nullable();
                $table->string('church_affiliation_and_address')->nullable();
                $table->enum('born_again', ['yes', 'no', 'not sure'])->nullable();
                $table->string('when_born_again')->nullable();
                // $table->text('salvation_experience')->nullable();


                $table->string('center')->nullable();
                $table->string('role')->nullable();
                $table->unsignedInteger('number_of_people_to_expect_from_your_center')->default(0)->nullable();
                $table->string('attended_before')->nullable();

                $table->string('pioneer')->nullable();
                $table->string('pioneer_where')->nullable();
                $table->string('pioneer_country')->nullable();
                $table->text('expectations')->nullable();
                $table->boolean('attended')->default(0);
                $table->timestamps();


                $table->foreign('program_id')->references('id')->on('programs')->onDelete('cascade');
                $table->foreign('participant_id')->references('id')->on('participants')->onDelete('cascade');
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('tlcilr');
    }
}
