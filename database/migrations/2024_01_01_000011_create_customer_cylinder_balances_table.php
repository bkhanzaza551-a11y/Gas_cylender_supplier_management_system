<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customer_cylinder_balances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->foreignId('dealer_id')->nullable()->constrained('dealers')->nullOnDelete();
            $table->foreignId('customer_id')->constrained('customers')->cascadeOnDelete();
            $table->foreignId('gas_type_id')->constrained('gas_types')->cascadeOnDelete();
            $table->foreignId('cylinder_size_id')->constrained('cylinder_sizes')->cascadeOnDelete();
            
            $table->integer('total_issued_qty')->default(0);
            $table->integer('total_returned_qty')->default(0);
            $table->integer('holding_balance_qty')->default(0);
            
            $table->timestamps();

            $table->unique(['company_id', 'dealer_id', 'customer_id', 'gas_type_id', 'cylinder_size_id'], 'cust_cyl_bal_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('customer_cylinder_balances');
    }
};
