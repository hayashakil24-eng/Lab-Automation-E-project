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
        Schema::create('employees', function (Blueprint $table) {
            $table->id(); // primary key
            $table->string('name'); // employee full name
            $table->string('email')->unique(); // unique email
            $table->string('password'); // hashed password
            $table->string('role')->default('tester'); // tester, admin, manager
$table->string('department_name')->nullable(); // pehle $table->integer('department_id');

            $table->timestamps();

            // foreign key relation (agar departments table banayi hai)
            $table->foreign('department_id')
                  ->references('id')->on('departments')
                  ->onDelete('set null'); 
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->dropForeign(['department_id']);
        });
        Schema::dropIfExists('employees');
    }
};
