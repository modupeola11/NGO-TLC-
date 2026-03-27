<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateEmailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('emails')) {
            Schema::create('emails', function (Blueprint $table) {
                $table->increments('id');

                $table->string('subject');
                $table->unsignedInteger('program_type_id')->nullable()->index();
                $table->unsignedInteger('program_id')->nullable()->index();
                // $table->string('program_filter')->nullable();
                // $table->string('program_filter_value')->nullable();
                $table->text('content');
                $table->boolean('join_us_table')->nullable();
                $table->enum('participants_type', ['ALL', 'ATTENDANTS ONLY', 'NOT ATTENDANTS ONLY'])->default('ATTENDANTS ONLY');
                $table->timestamps();

                $table->foreign('program_type_id')->references('id')->on('program_types')->onDelete('cascade');
                $table->foreign('program_id')->references('id')->on('programs')->onDelete('cascade');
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
        Schema::dropIfExists('emails');
    }
}
