<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
   public function up(): void
   {
       Schema::create('service_requests', function (Blueprint $table) {
           $table->id();
           $table->foreignId('user_id')->constrained('users')
           ->restrictOnDelete();
           $table->string('title', 100);
           $table->string('category');
           $table->string('location', 100);
           $table->text('description');
           $table->string('priority')->default('Low');
           $table->string('status')->default('Pending');
           $table->timestamps();
       });
   }
   public function down(): void
   {
       Schema::dropIfExists('service_requests');
   }
};
