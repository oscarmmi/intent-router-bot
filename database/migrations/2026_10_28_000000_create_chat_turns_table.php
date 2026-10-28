<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('chat_turns', function (Blueprint $table): void {
            $table->id();
            $table->string('session_key', 100)->index();
            $table->string('role', 10);
            $table->text('text');
            $table->string('intent')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('chat_turns');
    }
};
