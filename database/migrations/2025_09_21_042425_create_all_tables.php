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
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->text('address')->nullable();
            $table->timestamps();
        });

        Schema::create('opportunities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained('customers')->onDelete('cascade');
            $table->string('opportunity_code')->unique();
            $table->string('product_name');
            $table->date('buying_plan')->nullable();
            $table->decimal('order_value', 15, 2)->nullable();
            $table->enum('status', [
                'Inquiry Received',
                'Lead Acknowledgment',
                'Product Sourcing',
                'Price Shared',
                'Quotation Shared',
                'Follow Up',
                'Victory Stage'
            ])->default('Inquiry Received');
            $table->timestamps();
        });

        Schema::create('activity_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('opportunity_id')->constrained('opportunities')->onDelete('cascade');
            $table->date('date');
            $table->enum('status', ['Qualified', 'Clarity Pending', 'Disqualified']);
            $table->string('reason')->nullable();
            $table->timestamps();
        });

        Schema::create('decision_makers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('opportunity_id')->constrained('opportunities')->onDelete('cascade');
            $table->string('name');
            $table->string('email')->nullable();
            $table->string('mobile')->nullable();
            $table->timestamps();
        });

        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('opportunity_id')->constrained('opportunities')->onDelete('cascade');
            $table->string('name');
            $table->string('make')->nullable();
            $table->string('model')->nullable();
            $table->integer('quantity')->default(1);
            $table->decimal('target_price', 15, 2)->nullable();
            $table->timestamps();
        });

        Schema::create('tasks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('opportunity_id')->constrained('opportunities')->onDelete('cascade');
            $table->string('sales_person_name');
            $table->decimal('order_value', 15, 2)->nullable();
            $table->date('buying_plan')->nullable();
            $table->string('decision_maker_name')->nullable();
            $table->string('mobile')->nullable();
            $table->string('email')->nullable();
            $table->enum('lead_status', ['Qualified', 'Pending', 'Disqualified'])->nullable();
            $table->string('file_path')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('all_tables');
    }
};
