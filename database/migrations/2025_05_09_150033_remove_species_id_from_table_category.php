<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('categories', function (Blueprint $table) {
            // Remove the species_id column from the categories table
            $table->dropForeign(['species_id']);
            $table->dropColumn('species_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('categories', function (Blueprint $table) {
            // Add the species_id column back to the categories table
            $table->unsignedBigInteger('species_id')->nullable()->after('id');
            $table->foreign('species_id')->references('id')->on('species')->onDelete('cascade');
        // Add the foreign key constraint back to the species_id column 
        });
    }
};
