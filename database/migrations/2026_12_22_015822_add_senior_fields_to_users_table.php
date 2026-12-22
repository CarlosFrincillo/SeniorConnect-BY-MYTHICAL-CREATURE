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
    Schema::table('users', function (Blueprint $table) {
        $table->string('role')->default('senior')->after('password');
        $table->string('senior_id')->nullable()->after('role');
        $table->string('contact')->nullable()->after('senior_id');
        $table->string('address')->nullable()->after('contact');
    });
}

public function down(): void
{
    Schema::table('users', function (Blueprint $table) {
        $table->dropColumn(['role', 'senior_id', 'contact', 'address']);
    });
}

};
