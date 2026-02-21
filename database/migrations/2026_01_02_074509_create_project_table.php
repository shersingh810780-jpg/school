<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('project', function (Blueprint $table) {
            $table->id();
            $table->string('project_name');
            $table->string('start_date');
            $table->string('domain');
            $table->string('advance_payment');
            $table->string('total_amount');
            $table->string('due_payment');
            $table->string('technology');
            $table->string('description');
            $table->string('status');
            $table->string('client_name');
            $table->string('client_contact_number');
            $table->string('client_email');
            $table->string('client_address');
            $table->string('agreement');
            $table->string('license_key');
            $table->string('valid_upto');


            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('project');
    }
};
