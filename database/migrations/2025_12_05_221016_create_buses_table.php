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
        Schema::create('buses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained('schools')->cascadeOnDelete();
            $table->foreignId('driver_id')->constrained('users')->cascadeOnDelete();
            $table->string('plate_number')->unique();
            $table->foreignId('busAdmin_id')->nullable()->constrained('teachers')->nullOnDelete();
            $table->integer('capacity');
            $table->integer('bus_number');//يتم انشاء في المودل
            $table->enum('status', ['active', 'inactive', 'maintenance'])->default('active'); // الحالة
            $table->timestamps();
        
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('buses');
    }
};
