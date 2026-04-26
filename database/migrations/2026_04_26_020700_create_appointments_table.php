<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// FILE: database/migrations/2024_01_01_000002_create_appointments_table.php
return new class extends Migration {
    public function up(): void
    {
        Schema::create('appointments', function (Blueprint $table) {
            $table->id();
            $table->string('customer_name');
            $table->string('customer_contact');
            $table->foreignId('service_id')->constrained()->onDelete('cascade');
            $table->date('appointment_date');
            $table->time('appointment_time');
            $table->decimal('price', 8, 2);               // snapshot of service price
            $table->enum('status', ['pending','confirmed','completed','cancelled'])
                ->default('pending');
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('appointments'); }
};