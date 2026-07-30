<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('medicines', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('name');
            $table->foreignId('category_id')->nullable()->constrained('categories')->onDelete('set null');
            $table->decimal('unit_price', 10, 2);
            $table->integer('min_stock_alert')->default(10);
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('medicines');
    }
};