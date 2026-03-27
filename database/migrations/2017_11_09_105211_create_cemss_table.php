<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCemssTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('cemss')) {
            Schema::create('cemss', function (Blueprint $table) {
                $table->increments('id');
                $table->unsignedInteger('program_id')->nullable()->index();
                $table->unsignedInteger('participant_id')->nullable()->index();

                $table->string('contact_address');

                $table->string('school')->nullable();
                $table->string('department')->nullable();
                $table->string('level')->nullable();
                $table->string('fellowship')->nullable();
                $table->string('position_held_in_fellowship')->nullable();
                $table->date('date_commissioned')->nullable();
                $table->date('date_your_tenure_ends')->nullable();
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
        Schema::dropIfExists('cemss');
    }
}
