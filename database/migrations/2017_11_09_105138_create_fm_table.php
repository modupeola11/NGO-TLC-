<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateFmTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('fm')) {
            Schema::create('fm', function (Blueprint $table) {
                $table->increments('id');
                $table->unsignedInteger('program_id')->nullable()->index();
                $table->unsignedInteger('participant_id')->nullable()->index();

                // A. BIO-DATA
                $table->integer('age');
                $table->string('marital_status')->nullable();
                $table->string('vocation')->nullable();
                $table->string('place_of_work')->nullable();
                $table->string('school')->nullable();
                $table->string('department')->nullable();
                $table->string('level')->nullable();
                $table->string('languages_you_speak')->nullable();

                $table->string('contact_address');
                // $table->string('postal_address');

                $table->string('next_of_kin')->nullable();
                $table->string('next_of_kin_address')->nullable();

                // B. SPIRITUAL
                $table->enum('born_again', ['yes', 'no', 'not sure'])->nullable();
                $table->string('when_born_again')->nullable();
                $table->text('salvation_experience')->nullable();
                $table->boolean('involved_in_evangelism_before')->nullable();
                $table->boolean('ever_led_someone_to_christ')->nullable();
                $table->text('expectations')->nullable();
                $table->boolean('tattoo')->nullable();
                $table->string('tattoo_since_when')->nullable();

                // C. MISCELLANEOUS
                $table->string('local_church_and_denomination')->nullable();
                $table->string('campus_fellowship')->nullable();
                $table->string('pastors_name')->nullable();
                $table->string('pastors_address')->nullable();
                $table->string('role_in_church')->nullable();
                $table->boolean('in_support_of_your_interest_in_missions')->nullable();
                $table->boolean('are_you_in_good_health')->nullable();
                $table->boolean('physically_challenged')->nullable();
                $table->boolean('dietetic_restriction')->nullable();
                // $table->boolean('national_id_card')->nullable();
                // $table->boolean('drivers_license')->nullable();
                $table->boolean('international_passport')->nullable();
                $table->boolean('do_you_drive')->nullable();
                $table->string('grade_of_license')->nullable();
                $table->string('preferred_form_of_transportation');
                $table->boolean('involved_in_tkp_programs_or_outreaches')->nullable();
                $table->string('which_one')->nullable();
                $table->string('when_you_participated')->nullable();
                $table->boolean('participated_in_fm_before')->nullable();
                $table->string('when_you_participated_in_fm')->nullable();
                $table->text('understanding_of_local_and_global_missions');
                $table->text('explain_mathew_24_vs_14');
                $table->string('signature')->default('img/sign.jpg');
                $table->string('date')->nullable();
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
        Schema::dropIfExists('fm');
    }
}
