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
        Schema::create('teachers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained('schools')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('specilaiz');
            $table->integer('expirt_years')->nullable();
            $table->enum('degree',['Dib','Bic','master,dr'])->default('Dib');
            $table->integer('salary')->nullable();
            $table->timestamps();
            //لازم اضافة صورة الشهادة وصور ةالعقد او صورة لليفي 
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('teachers');
    }
};
