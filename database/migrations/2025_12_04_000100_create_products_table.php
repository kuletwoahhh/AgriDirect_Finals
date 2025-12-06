<?php

declare(strict_types=1);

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
        Schema::create('products', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('image_path')->nullable();
            $table->string('status')->default('available'); // available, to_arrive, sold_out
            $table->decimal('price_per_kilo', 8, 2);
            $table->unsignedInteger('stock_in_kilos')->default(0);
            $table->string('seller_name')->nullable();
            $table->string('seller_contact')->nullable();
            $table->string('seller_address')->nullable();
            $table->date('harvested_at')->nullable();
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};

