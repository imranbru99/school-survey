<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0380_supply', function (Blueprint $table) {
            $table->id();
            $table->string('contact_name');
            $table->unsignedInteger('min_order')->default(0);
            $table->string('warehouse_name');
            $table->text('supply_note')->nullable();
            $table->unsignedInteger('pack_qty')->default(0);
            $table->boolean('preferred')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0380_supply');
    }
};
