<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();                                                       // auto-increment primary key
            $table->foreignId('category_id')
                  ->constrained('categories')
                  ->onDelete('cascade');                                        // FK → categories.id
            $table->string('name');                                             // product name
            $table->decimal('price', 10, 2);                                   // price with 2 decimal places
            $table->integer('stock');                                           // stock quantity
            $table->timestamps();                                               // created_at, updated_at
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
