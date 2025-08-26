<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('gold_purchases', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->decimal('weight', 8, 2); // وزن به گرم
            $table->decimal('price_per_gram', 15, 2); // قیمت خرید هر گرم
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gold_purchases');
    }
};
