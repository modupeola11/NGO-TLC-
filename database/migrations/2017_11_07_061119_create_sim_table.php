<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateSimTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('sim')) {
            Schema::create('sim', function (Blueprint $table) {
                $table->increments('id');
                $table->unsignedInteger('program_id')->nullable()->index();
                $table->unsignedInteger('participant_id')->nullable()->index();

                $table->boolean('become_a_member_of_tkpnetwork')->nullable();
                $table->boolean('feel_called_into_missions')->nullable();
                $table->boolean('volunteer_next_holiday')->nullable();
                $table->boolean('know_more_about_tkp')->nullable();
                $table->string('financial_support')->nullable();

                $table->string('contact_address');
                $table->string('postal_address')->nullable();
                $table->string('school')->nullable();
                $table->string('fellowship')->nullable();
                $table->string('department')->nullable();
                $table->string('level')->nullable();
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
        Schema::dropIfExists('sim');
    }
}
