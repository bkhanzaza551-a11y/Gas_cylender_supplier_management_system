<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('filling_orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->foreignId('dealer_id')->constrained('dealers')->cascadeOnDelete();
            $table->string('ref_number');
            $table->date('order_date');
            $table->string('status')->default('sent');
            $table->integer('total_sent_empty')->default(0);
            $table->integer('total_received_filled')->default(0);
            $table->decimal('filling_charge_total', 15, 2)->default(0);
            $table->date('received_date')->nullable();
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('filling_order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('filling_order_id')->constrained('filling_orders')->cascadeOnDelete();
            $table->foreignId('gas_type_id')->constrained('gas_types')->cascadeOnDelete();
            $table->foreignId('cylinder_size_id')->constrained('cylinder_sizes')->cascadeOnDelete();
            $table->integer('sent_empty_qty')->default(0);
            $table->integer('received_filled_qty')->default(0);
            $table->decimal('unit_filling_charge', 15, 2)->default(0);
            $table->decimal('total_charge', 15, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('filling_order_items');
        Schema::dropIfExists('filling_orders');
    }
};
