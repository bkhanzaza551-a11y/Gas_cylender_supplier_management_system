<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inventories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->foreignId('dealer_id')->nullable()->constrained('dealers')->cascadeOnDelete();
            $table->foreignId('gas_type_id')->constrained('gas_types')->cascadeOnDelete();
            $table->foreignId('cylinder_size_id')->constrained('cylinder_sizes')->cascadeOnDelete();
            
            $table->integer('total_owned_qty')->default(0);
            $table->integer('filled_qty')->default(0);
            $table->integer('empty_qty')->default(0);
            $table->integer('at_company_qty')->default(0);
            $table->integer('with_customers_qty')->default(0);
            $table->integer('damaged_qty')->default(0);
            
            $table->timestamps();

            $table->unique(['company_id', 'dealer_id', 'gas_type_id', 'cylinder_size_id'], 'inv_comp_dlr_gas_sz_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inventories');
    }
};
