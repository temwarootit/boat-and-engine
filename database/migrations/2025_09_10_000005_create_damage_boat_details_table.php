<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDamageBoatDetailsTable extends Migration
{
    public function up()
    {
        Schema::create('damage_boat_details', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('owner_fullname');
            $table->string('owner_island');
            $table->string('village')->nullable();
            $table->string('fa_ro_name');
            $table->date('date_today')->nullable();
            $table->string('owner_phone_number')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }
}
