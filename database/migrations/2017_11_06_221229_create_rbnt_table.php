<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateRbntTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('rbnt')) {
            Schema::create('rbnt', function (Blueprint $table) {
                $table->increments('id');
                $table->unsignedInteger('program_id')->nullable()->index();
                $table->unsignedInteger('participant_id')->nullable()->index();

                $table->string('financial_support')->nullable();
                $table->string('material_support')->nullable();
                $table->boolean('pray_for_tkp')->nullable();
                $table->boolean('monday')->nullable();
                $table->boolean('tuesday')->nullable();
                $table->boolean('wednesday')->nullable();
                $table->boolean('thursday')->nullable();
                $table->boolean('friday')->nullable();

                $table->integer('age');
                // $table->enum('gender', ['male', 'female'])->nullable();
                $table->string('contact_address');
                $table->string('church_affiliation_and_address');
                $table->string('educational_qualification');
                $table->string('job_retired_from');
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
        Schema::dropIfExists('rbnt');
    }
}
