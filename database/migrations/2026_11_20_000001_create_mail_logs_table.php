<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mail_logs', function (Blueprint $table) {
            $table->id();
            $table->string('status', 20)->default('pending')->index(); // pending | sent | failed
            $table->string('mailer', 50)->nullable();
            $table->string('from_address')->nullable();
            $table->string('to_address')->index();
            $table->string('reply_to')->nullable();
            $table->string('subject', 500)->nullable();
            $table->longText('body')->nullable();
            $table->string('message_id')->nullable();
            $table->text('error')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->timestamp('sent_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mail_logs');
    }
};
