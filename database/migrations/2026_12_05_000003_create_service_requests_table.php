<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('service_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('technician_id')->nullable()->constrained()->nullOnDelete();
            $table->string('appliance_type');
            $table->string('brand_model');
            $table->string('serial_number', 100)->nullable();
            $table->string('service_type', 20);   // repair | installation | maintenance | cleaning
            $table->string('service_method', 20); // home | walk_in
            $table->date('preferred_date');
            $table->string('preferred_time', 30);
            $table->text('description');
            $table->string('status', 20)->default('pending'); // pending | confirmed | in_progress | completed | cancelled
            $table->timestamps();

            $table->index('status');
            $table->index(['user_id', 'status']);
            $table->index('preferred_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('service_requests');
    }
};
