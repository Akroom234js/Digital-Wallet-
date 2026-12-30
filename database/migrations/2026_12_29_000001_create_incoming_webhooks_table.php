<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {//Blueprint : هو نوع الكلاس
        //← المتحوّل اللي بيجمع أوامر إنشاء الجدول (مثل $table->id(); و$table->timestamps();).
        Schema::create('incoming_webhooks', function (Blueprint $table): void {
            $table->id();
            $table->string('bank', 32)->index();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->longText('payload');
            $table->string('status', 20)->default('pending')->index();
            $table->text('error')->nullable();
            $table->timestamp('processed_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('incoming_webhooks');
    }
};
