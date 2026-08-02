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
        Schema::create('schools', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150);
            $table->string('email', 100)->unique(); // لتسجيل الدخول كـ School Guard
            $table->string('phone', 20)->nullable()->unique();
            $table->string('address', 255)->nullable();
            // $table->string('password');
            $table->decimal('longitude', 11, 8)->nullable();
            $table->decimal('latitude', 10, 8)->nullable();
            $table->string('logo_image')->nullable();
            //العام الدراسي المطلوب البحث فيه سواء على نتيجة او شي معين
            // $table->string('current_session')->nullable();
            //العام الدراسي لهذي السنه التي نحن فيها
            $table->string('accademic_year')->nullable();//2025-2026
            $table->date('start_first_term')->nullable();
            $table->date('end_first_term')->nullable();
            $table->date('start_second_term')->nullable();
            $table->date('end_second_term')->nullable();

            $table->enum('status', ['active', 'inactive', 'suspended'])->default('active');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('schools');
    }
};
