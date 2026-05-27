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
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_number')->unique();
            $table->date('invoice_date');
            $table->integer('customer_id');
            $table->string('customer_name');
            $table->decimal('project_cost', 15, 2)->default(0.00); ;
            $table->decimal('gst_rate', 15, 2)->default(0.00);
            $table->decimal('gst_amount', 15, 2)->default(0.00);
            $table->decimal('total_amount', 15, 2)->default(0.00);
            $table->decimal('advance_payment', 15, 2)->default(0.00);
            $table->decimal('balance_amount', 15, 2)->default(0.00);
           $table->enum('status', ['paid', 'unpaid', 'pending'])->default('pending');   
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};
