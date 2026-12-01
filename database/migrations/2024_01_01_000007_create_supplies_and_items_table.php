<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('supplies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->foreignId('dealer_id')->constrained('dealers')->cascadeOnDelete();
            $table->string('dc_number');
            $table->date('date');
            $table->integer('total_cylinders')->default(0);
            $table->decimal('total_volume_cum', 10, 3)->default(0);
            $table->decimal('total_weight_kg', 10, 2)->default(0);
            $table->decimal('subtotal', 15, 2)->default(0);
            $table->decimal('discount', 15, 2)->default(0);
            $table->decimal('net_amount', 15, 2)->default(0);
            $table->decimal('paid_amount', 15, 2)->default(0);
            $table->string('payment_method')->default('credit');
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('supply_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('supply_id')->constrained('supplies')->cascadeOnDelete();
            $table->foreignId('gas_type_id')->constrained('gas_types')->cascadeOnDelete();
            $table->foreignId('cylinder_size_id')->constrained('cylinder_sizes')->cascadeOnDelete();
            $table->integer('filled_qty_supplied')->default(0);
            $table->integer('empty_qty_returned')->default(0);
            $table->decimal('unit_rate', 15, 2)->default(0);
            $table->decimal('volume_cum', 10, 3)->default(0);
            $table->decimal('weight_kg', 10, 2)->default(0);
            $table->decimal('total_amount', 15, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('supply_items');
        Schema::dropIfExists('supplies');
    }
};
