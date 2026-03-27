<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTiTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('ti')) {
            Schema::create('ti', function (Blueprint $table) {
                $table->increments('id');
                $table->unsignedInteger('program_id')->nullable()->index();
                $table->unsignedInteger('participant_id')->nullable()->index();

                // A. BIO-DATA
                $table->date('date_of_birth')->nullable();
                $table->string('marital_status')->nullable();
                $table->string('spouse_nationality')->nullable();
                $table->string('profession')->nullable();
                $table->string('occupation')->nullable();
                $table->string('academic_attainment');
                $table->string('medical_history')->nullable();
                $table->string('blood_group')->nullable();
                $table->string('genotype')->nullable();
                $table->boolean('tattoo')->nullable();

                $table->string('contact_address');
                $table->string('postal_address')->nullable();

                $table->string('next_of_kin')->nullable();
                $table->string('next_of_kin_address')->nullable();

                // B. SPIRITUAL
                $table->enum('born_again', ['yes', 'no', 'not sure'])->nullable();
                $table->string('when_born_again')->nullable();
                $table->text('salvation_experience')->nullable();
                $table->boolean('definite_call_into_missions')->nullable();
                $table->text('definite_call_into_missions_how')->nullable();
                $table->string('what_aspect_of_missions')->nullable();
                $table->string('field_of_service')->nullable();
                $table->boolean('involved_in_evangelism_before')->nullable();
                $table->boolean('ever_led_someone_to_christ')->nullable();
                $table->text('expectations')->nullable();
                $table->string('how_soon_do_you_hope_to_begin_mission_service')->nullable();
                $table->string('how_long_do_you_intend_to_serve')->nullable();
                $table->boolean('i_am_a_christian_professional')->nullable();
                $table->string('christian_profession')->nullable();
                $table->boolean('church_planting')->nullable();
                $table->boolean('short_term_outreaches')->nullable();
                $table->boolean('resources_mobilisation_for_missions')->nullable();
                $table->boolean('intercession_for_missions')->nullable();
                $table->boolean('administrative_support_at_missions_office')->nullable();

                // C. MISCELLANEOUS
                $table->string('local_church_and_denomination')->nullable();
                $table->string('pastors_name')->nullable();
                $table->string('pastors_address')->nullable();
                $table->string('role_in_church')->nullable();
                $table->boolean('are_you_in_good_health')->nullable();
                $table->boolean('physically_challenged')->nullable();
                $table->boolean('dietetic_restriction')->nullable();
                $table->string('languages_you_speak')->nullable();
                $table->string('what_you_do_for_relaxation')->nullable();
                $table->string('if_admitted_can_you_forsee_any_hinderance')->nullable();
                $table->string('additional_information')->nullable();
                $table->string('signature')->default('img/sign.jpg');
                $table->string('date')->nullable();

                $table->string('edition')->nullable();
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
        Schema::dropIfExists('ti');
    }
}
