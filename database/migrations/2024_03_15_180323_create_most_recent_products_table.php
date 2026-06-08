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
        Schema::create('most_recent_products', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('user_id')->unsigned();
            $table->bigInteger('product_id')->unsigned(); // Changed to singular 'product_id'
            $table->integer('qty')->default(1); // Corrected 'interger' to 'integer'
            $table->timestamps();
            
            $table->foreign('product_id')->references('id')->on('products')->onDelete('cascade'); // Changed to singular 'product_id'
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });   
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('most_recent_products');
    }
};
