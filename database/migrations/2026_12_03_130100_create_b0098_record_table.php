<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0098_record', function (Blueprint $table) {
            $table->id();
            $table->string('member_code');
            $table->unsignedInteger('points_balance')->default(0);
            $table->string('tier_name');
            $table->boolean('reward_ready')->default(false);
            $table->date('opened_on')->nullable();
            $table->date('due_on')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0098_record');
    }
};
