<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateParticipantsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('participants')) {
            Schema::create('participants', function (Blueprint $table) {
                $table->increments('id');
                $table->string('passport')->default('img/user.jpg');
                $table->string('title');
                $table->string('name');
                $table->string('telephone');
                $table->string('email')->nullable();
                $table->enum('gender', ['male', 'female'])->nullable();
                $table->string('country')->nullable();
                $table->timestamps();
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
        Schema::dropIfExists('participants');
    }
}
