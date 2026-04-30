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
        Schema::table('schools', function (Blueprint $table) {
            $table->string('current_session')->nullable();
            $table->date('start_first_term')->nullable();
            $table->date('end_first_term')->nullable();
            $table->date('start_second_term')->nullable();
            $table->date('end_second_term')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('schools', function (Blueprint $table) {
            $table->dropColumn([
                'current_session',
                'start_first_term',
                'end_first_term',
                'start_second_term',
                'end_second_term'
            ]);
        });
    }
};
