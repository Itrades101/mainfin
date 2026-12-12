<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInvestmentPlansTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('investment_plans', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->decimal('min_amount', 15, 2);
            $table->decimal('max_amount', 15, 2);
            $table->decimal('interest_rate', 5, 2); // Percentage
            $table->enum('interest_type', ['percentage', 'fixed'])->default('percentage');
            $table->integer('duration_days'); // Investment duration in days
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->text('features')->nullable(); // JSON array of features
            $table->string('icon')->nullable(); // Icon class or image
            $table->string('color')->default('primary'); // Color theme
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('investment_plans');
    }
}
