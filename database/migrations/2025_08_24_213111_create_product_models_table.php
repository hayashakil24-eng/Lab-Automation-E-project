<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
           $table->string('product_id', 10)->primary(); // 10-digit code
$table->string('product_code', 20);
$table->integer('revise_no');
$table->string('manufacturing_no', 20);
$table->string('product_name', 100);
$table->string('product_type', 50);
$table->date('manufacture_date');
$table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
