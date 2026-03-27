<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTimTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('tim')) {
            Schema::create('tim', function (Blueprint $table) {
                $table->increments('id');
                $table->unsignedInteger('program_id')->nullable()->index();
                $table->unsignedInteger('participant_id')->nullable()->index();

                $table->boolean('become_a_member_of_fact')->nullable();
                $table->boolean('know_more_about_missionary_work')->nullable();
                $table->boolean('visit_mission_fields')->nullable();
                $table->boolean('school_proprietor')->nullable();
                $table->string('other_inquiries')->nullable();

                $table->string('status');
                $table->string('contact_address');
                $table->string('school_address');
                $table->string('postal_address')->nullable();
                $table->string('age');
                $table->string('highest_academic_qualification');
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
        Schema::dropIfExists('tim');
    }
}
