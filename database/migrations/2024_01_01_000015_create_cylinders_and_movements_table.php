<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cylinders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->string('serial_number');
            $table->string('barcode')->nullable();
            $table->string('qr_code')->nullable();
            $table->foreignId('gas_type_id')->constrained('gas_types')->cascadeOnDelete();
            $table->foreignId('cylinder_size_id')->constrained('cylinder_sizes')->cascadeOnDelete();
            
            $table->string('owner_type')->default('dealer');
            $table->unsignedBigInteger('owner_id')->nullable();
            
            $table->string('current_holder_type')->default('dealer');
            $table->unsignedBigInteger('current_holder_id')->nullable();
            
            $table->string('status')->default('available');
            $table->date('manufacturing_date')->nullable();
            $table->date('last_inspection_date')->nullable();
            $table->boolean('is_active')->default(true);
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->unique(['company_id', 'serial_number'], 'comp_cyl_serial_unique');
        });

        Schema::create('cylinder_movements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cylinder_id')->constrained('cylinders')->cascadeOnDelete();
            $table->string('from_holder_type')->nullable();
            $table->unsignedBigInteger('from_holder_id')->nullable();
            $table->string('to_holder_type')->nullable();
            $table->unsignedBigInteger('to_holder_id')->nullable();
            $table->string('status_before')->nullable();
            $table->string('status_after')->nullable();
            $table->string('reference_type')->nullable();
            $table->unsignedBigInteger('reference_id')->nullable();
            $table->date('movement_date');
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cylinder_movements');
        Schema::dropIfExists('cylinders');
    }
};
