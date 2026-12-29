<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rewards', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->unsignedInteger('cost');
            $table->unsignedInteger('stock')->nullable();   // null = Unlimited
            $table->boolean('active')->default(true);
            $table->string('icon')->default('gift');
            $table->string('color')->default('latte');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rewards');
    }
};
