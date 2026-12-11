<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('service_requests', function (Blueprint $table) {
            // Where the technician should go (home service only).
            $table->string('service_address')->nullable()->after('service_method');
            $table->string('landmark')->nullable()->after('service_address');
            $table->decimal('latitude', 10, 7)->nullable()->after('landmark');
            $table->decimal('longitude', 10, 7)->nullable()->after('latitude');

            // Shown to the customer when the admin declines / cancels a request.
            $table->text('decline_reason')->nullable()->after('status');
        });
    }

    public function down(): void
    {
        Schema::table('service_requests', function (Blueprint $table) {
            $table->dropColumn(['service_address', 'landmark', 'latitude', 'longitude', 'decline_reason']);
        });
    }
};
