<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sales', function (Blueprint $table) {
            $table->foreignId('cash_register_id')->nullable()->after('user_id')->constrained()->onDelete('set null');
            $table->foreignId('patient_id_ref')->nullable()->after('patient_name')->constrained('patients')->onDelete('set null');
            $table->foreignId('prescription_id')->nullable()->after('patient_id_ref')->constrained()->onDelete('set null');
        });

        Schema::table('batches', function (Blueprint $table) {
            $table->foreignId('purchase_order_id')->nullable()->after('supplier_id')->constrained()->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('sales', function (Blueprint $table) {
            $table->dropForeign(['cash_register_id']);
            $table->dropForeign(['patient_id_ref']);
            $table->dropForeign(['prescription_id']);
            $table->dropColumn(['cash_register_id', 'patient_id_ref', 'prescription_id']);
        });

        Schema::table('batches', function (Blueprint $table) {
            $table->dropForeign(['purchase_order_id']);
            $table->dropColumn('purchase_order_id');
        });
    }
};
