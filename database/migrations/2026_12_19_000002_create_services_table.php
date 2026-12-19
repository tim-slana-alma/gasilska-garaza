<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            // Vozilo s servisno zgodovino mora ostati v evidenci.
            $table->foreignId('vehicle_id')->constrained()->restrictOnDelete();
            $table->string('title', 120);
            $table->date('serviced_at')->index();
            $table->decimal('cost', 10, 2);
            $table->string('workshop', 100)->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
