<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('queues', function (Blueprint $table) {
            $table->id();
            $table->foreignId('registration_id')->unique()->constrained()->cascadeOnDelete();
            $table->date('queue_date');
            $table->unsignedInteger('queue_number');
            $table->string('status', 20)->default('waiting');
            $table->timestamps();

            // Nomor antrean tidak boleh kembar pada hari yang sama
            $table->unique(['queue_date', 'queue_number']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('queues');
    }
};
