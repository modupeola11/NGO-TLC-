<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateJoinUsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('join_us')) {
            Schema::create('join_us', function (Blueprint $table) {
                $table->increments('id');
                // $table->unsignedInteger('program_id')->nullable()->index();
                $table->unsignedInteger('participant_id')->nullable()->index();

                $table->string('name');
                $table->string('address');
                $table->string('telephone');
                $table->string('email')->nullable();
                $table->string('profession')->nullable();
                $table->string('church_affiliation')->nullable();
                $table->string('nationality')->nullable();
                $table->string('country_of_residence')->nullable();
                $table->string('city_of_location')->nullable();
                $table->string('i_will_like_to_join_tkp_as');
                $table->timestamps();

                // $table->foreign('program_id')->references('id')->on('programs')->onDelete('cascade');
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
        Schema::dropIfExists('join_us');
    }
}
