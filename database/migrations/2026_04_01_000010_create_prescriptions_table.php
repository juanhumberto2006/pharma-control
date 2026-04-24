<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('prescriptions', function (Blueprint $table) {
            $table->id();
            $table->string('prescription_number')->unique();
            $table->foreignId('patient_id')->constrained()->onDelete('cascade');
            $table->foreignId('sale_id')->nullable()->constrained()->onDelete('set null');
            $table->string('doctor_name')->nullable();
            $table->string('doctor_license')->nullable();
            $table->text('diagnosis')->nullable();
            $table->text('medications')->nullable();
            $table->string('photo_path')->nullable();
            $table->date('prescribed_date');
            $table->date('expiry_date')->nullable();
            $table->enum('status', ['activa', 'usada', 'vencida', 'anulada'])->default('activa');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prescriptions');
    }
};
