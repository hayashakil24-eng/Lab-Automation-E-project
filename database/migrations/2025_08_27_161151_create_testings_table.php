<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('testings', function (Blueprint $table) {
            // Primary Key (12 digit string)
            $table->string('testing_id', 12)->primary();

            // Foreign Key (must match products.product_id -> 10 digit string)
            $table->string('product_id', 10);

            // Other Columns
            $table->string('testing_code')->unique();
            $table->string('testing_type');
            $table->date('testing_date');
            $table->string('tested_by');
            $table->string('result');
            $table->string('status');

            $table->timestamps();

            // Foreign key relation
            $table->foreign('product_id')
                  ->references('product_id')
                  ->on('products')
                  ->onDelete('cascade'); // delete product => delete its testings
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('testings');
    }
};
