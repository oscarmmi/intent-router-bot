<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('intent_hits', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('chat_turn_id')->constrained()->cascadeOnDelete();
            $table->string('intent');
            $table->decimal('confidence', 5, 4);
            $table->string('handler');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('intent_hits');
    }
};
