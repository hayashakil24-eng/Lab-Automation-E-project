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
        Schema::table('employees', function (Blueprint $table) {
            $table->string('department_name')->nullable()->after('role'); // add department_name column
            $table->dropColumn('department_id'); // agar purani column chahiye nahi
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->dropColumn('department_name');
            $table->integer('department_id')->nullable()->after('role'); // rollback ke liye
        });
    }
};
