<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migration.
     */
    public function up(): void
    {
        Schema::create('lucky_attempts', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('access_link_id')->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('random_number');
            $table->string('result', 4);
            $table->decimal('win_amount', 8, 2);
            $table->timestamps();

            $table->index(['access_link_id', 'created_at']);
        });
    }

    /**
     * Reverse the migration.
     */
    public function down(): void
    {
        Schema::dropIfExists('lucky_attempts');
    }
};
