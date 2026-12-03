<?php

namespace App\Console\Commands;

use App\Services\BookingService;
use App\Services\NotificationService;
use Illuminate\Console\Command;

class SendBookingReminders extends Command
{
    protected $signature = 'bookings:process-scheduled';

    protected $description = 'Menandai booking lampau sebagai Selesai dan mengirim pengingat kegiatan mendatang.';

    public function handle(BookingService $bookingService, NotificationService $notificationService): int
    {
        $completed = $bookingService->completePastBookings();
        $reminded = $notificationService->sendUpcomingReminders();

        $this->info("Completed: {$completed}, Reminders sent: {$reminded}");

        return self::SUCCESS;
    }
}
