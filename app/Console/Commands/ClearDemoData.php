<?php

namespace App\Console\Commands;

use App\Models\Appointment;
use App\Models\ChatMessage;
use App\Models\RequestAttachment;
use App\Models\RequestUpdate;
use App\Models\ServiceRequest;
use App\Models\Technician;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ClearDemoData extends Command
{
    protected $signature = 'applifix:clear-demo {--force : Skip the confirmation question}';

    protected $description = 'Delete the sample customers, technicians and bookings created by the old seeder (real data is kept)';

    /** Exactly what the old DatabaseSeeder created. Nothing else is touched. */
    private const DEMO_CUSTOMERS = [
        'maria@example.com', 'paolo@example.com', 'liza@example.com',
        'jerome@example.com', 'trisha@example.com',
    ];

    private const DEMO_TECHNICIANS = [
        'ramon@applifix.test', 'angela@applifix.test', 'carlos@applifix.test', 'joel@applifix.test',
    ];

    public function handle(): int
    {
        $customerIds = User::where('role', User::ROLE_CUSTOMER)->whereIn('email', self::DEMO_CUSTOMERS)->pluck('id');
        $technicianIds = Technician::withTrashed()->whereIn('email', self::DEMO_TECHNICIANS)->pluck('id');
        $requestIds = ServiceRequest::whereIn('user_id', $customerIds)->pluck('id');

        $this->table(['Sample data found', 'Count'], [
            ['Customers', $customerIds->count()],
            ['Technicians', $technicianIds->count()],
            ['Bookings', $requestIds->count()],
        ]);

        if ($customerIds->isEmpty() && $technicianIds->isEmpty()) {
            $this->info('Nothing to remove. Your data is already clean.');

            return self::SUCCESS;
        }

        if (! $this->option('force') && ! $this->confirm('Delete this sample data? Real customers and bookings are not touched.')) {
            return self::SUCCESS;
        }

        DB::transaction(function () use ($customerIds, $technicianIds, $requestIds) {
            RequestAttachment::whereIn('service_request_id', $requestIds)->get()
                ->each(fn (RequestAttachment $a) => Storage::delete($a->path));

            Appointment::whereIn('service_request_id', $requestIds)->delete();
            RequestUpdate::whereIn('service_request_id', $requestIds)->delete();
            RequestAttachment::whereIn('service_request_id', $requestIds)->delete();
            ServiceRequest::whereIn('id', $requestIds)->delete();
            ChatMessage::whereIn('customer_id', $customerIds)->delete();

            // Real bookings that were assigned to a sample technician lose that assignment.
            Appointment::whereIn('technician_id', $technicianIds)->delete();
            ServiceRequest::whereIn('technician_id', $technicianIds)->update(['technician_id' => null]);

            Technician::withTrashed()->whereIn('id', $technicianIds)->forceDelete();
            User::whereIn('id', $customerIds)->delete();
        });

        $this->info('Sample data removed. Only real customers, technicians and bookings remain.');

        return self::SUCCESS;
    }
}
