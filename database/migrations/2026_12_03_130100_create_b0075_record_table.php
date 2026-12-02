<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0075_record', function (Blueprint $table) {
            $table->id();
            $table->string('counter_name');
            $table->string('sku_code');
            $table->string('aisle_code');
            $table->string('reference_code');
            $table->unsignedInteger('quantity_count')->default(0);
            $table->decimal('balance_due', 12, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0075_record');
    }
};
