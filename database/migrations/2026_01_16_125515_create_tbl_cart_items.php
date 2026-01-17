<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::dropIfExists('tbl_cart_items');
        Schema::create('tbl_cart_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cart_id')->constrained('tbl_carts')->onDelete('cascade');
            $table->foreignId('product_id')->constrained('tbl_products')->onDelete('cascade');
            $table->integer('qty')->default(1);
            $table->decimal('price_at_time', 10, 2);
            $table->timestamps();

            $table->unique(['cart_id', 'product_id']); // Prevent duplicates
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tbl_cart_items');
    }
};
