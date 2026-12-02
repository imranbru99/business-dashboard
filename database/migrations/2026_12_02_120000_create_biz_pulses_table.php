<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('biz_pulses', function (Blueprint $table) {
            $table->id();
            $table->date('week_of')->nullable();
            $table->decimal('revenue', 12, 2)->default(0);
            $table->decimal('costs', 12, 2)->default(0);
            $table->string('decision');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('biz_pulses');
    }
};
