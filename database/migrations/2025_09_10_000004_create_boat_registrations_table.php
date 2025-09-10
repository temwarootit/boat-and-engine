<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBoatRegistrationsTable extends Migration
{
    public function up()
    {
        Schema::create('boat_registrations', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->date('register_date');
            $table->string('fa_response_officer');
            $table->string('island')->nullable();
            $table->string('village');
            $table->string('full_name');
            $table->string('owner_phone_number')->nullable();
            $table->string('owner_address');
            $table->string('boat_type');
            $table->date('date_constructed')->nullable();
            $table->string('number_of_boat');
            $table->string('builder_name')->nullable();
            $table->string('builder_address')->nullable();
            $table->string('intended_operation')->nullable();
            $table->string('boat_length')->nullable();
            $table->string('boat_beam')->nullable();
            $table->string('registration_number')->nullable();
            $table->string('propulsion_details')->nullable();
            $table->string('engine_output')->nullable();
            $table->string('engine_fuel')->nullable();
            $table->string('engine_manufacturer')->nullable();
            $table->string('engine_type')->nullable();
            $table->string('number_of_engine')->nullable();
            $table->string('serial_number')->nullable();
            $table->string('boat_purposes');
            $table->string('obm_tools')->nullable();
            $table->string('safety_gear')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }
}
