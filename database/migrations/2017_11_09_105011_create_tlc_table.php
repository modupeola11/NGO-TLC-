<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTlcTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('tlc')) {
            Schema::create('tlc', function (Blueprint $table) {
                $table->increments('id');
                $table->unsignedInteger('program_id')->nullable()->index();
                $table->unsignedInteger('participant_id')->nullable()->index();

                $table->boolean('go_with_tkp_for_tlc')->nullable();
                $table->string('financial_support')->nullable();
                $table->boolean('vehicle_will_be_available')->nullable();
                $table->boolean('like_to_be_a_counselor_during_tlc')->nullable();
                $table->boolean('involved_in_follow_up')->nullable();
                $table->boolean('know_more_about_missionary_work')->nullable();

                $table->string('age');
                $table->string('contact_address');
                $table->string('church_affiliation_and_address');
                $table->enum('born_again', ['yes', 'no', 'not sure'])->nullable();
                $table->string('when_born_again')->nullable();
                // $table->text('salvation_experience')->nullable();
                $table->string('additional_information')->nullable();

                $table->string('city_participate')->nullable();
                $table->string('city_location')->nullable();
                $table->string('country_location')->nullable();
                $table->string('center')->nullable();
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
        Schema::dropIfExists('tlc');
    }
}
