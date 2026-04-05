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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('package_id')->nullable()->constrained("packages")->onUpdate('cascade')->onDelete('set null');
            $table->foreignId('user_id')->nullable()->constrained("users")->onUpdate('cascade')->onDelete('set null');
            $table->foreignId('currency_id')->nullable()->constrained("currenies")->onUpdate('cascade')->onDelete('set null');
            $table->decimal("amount");
            $table->string("receipt")->nullable();
            $table->enum("status", ["pending", "approve", "reject"])->default("pending");
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
