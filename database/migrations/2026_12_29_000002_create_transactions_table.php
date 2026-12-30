<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('incoming_webhook_id')->nullable()->constrained()->nullOnDelete();
            $table->string('bank', 32);
            $table->string('reference', 128);
            $table->unsignedBigInteger('amount_minor');
            $table->string('currency', 3)->default('SAR');
            $table->date('transaction_date');
            $table->json('metadata')->nullable();
            $table->timestamps();

            $table->unique(['bank', 'reference']);
            $table->index(['user_id', 'transaction_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
