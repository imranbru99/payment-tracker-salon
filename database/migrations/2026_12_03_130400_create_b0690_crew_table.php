<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0690_crew', function (Blueprint $table) {
            $table->id();
            $table->string('role_title');
            $table->decimal('hourly_rate', 12, 2)->default(0);
            $table->boolean('active_crew')->default(false);
            $table->string('station_name');
            $table->boolean('overtime_ok')->default(false);
            $table->string('badge_code');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0690_crew');
    }
};
