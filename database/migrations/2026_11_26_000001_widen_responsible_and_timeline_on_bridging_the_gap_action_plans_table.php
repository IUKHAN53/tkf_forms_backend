<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * "Responsible" and "Timeline" were VARCHAR(255) while every other action-plan
 * column is TEXT, so an Excel row naming several responsible parties failed the
 * whole import with "Data too long for column 'who_is_responsible'". Make them
 * TEXT like the rest.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bridging_the_gap_action_plans', function (Blueprint $table) {
            $table->text('who_is_responsible')->nullable()->change();
            $table->text('timeline')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('bridging_the_gap_action_plans', function (Blueprint $table) {
            $table->string('who_is_responsible')->nullable()->change();
            $table->string('timeline')->nullable()->change();
        });
    }
};
