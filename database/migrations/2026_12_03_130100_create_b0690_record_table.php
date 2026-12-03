<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0690_record', function (Blueprint $table) {
            $table->id();
            $table->string('service_name');
            $table->string('stylist_name');
            $table->boolean('retail_added')->default(false);
            $table->string('reference_code');
            $table->decimal('tax_amount', 12, 2)->default(0);
            $table->string('source_name');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0690_record');
    }
};
