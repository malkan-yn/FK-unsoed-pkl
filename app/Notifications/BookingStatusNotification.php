<?php

namespace App\Notifications;

use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Route;

class BookingStatusNotification extends Notification
{
    use Queueable;

    public function __construct(
        public Booking $booking,
        public string $title,
        public string $message,
        public string $category = 'info'
    ) {
    }

    /**
     * @return list<string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        $roomName = $this->booking->relationLoaded('room')
            ? $this->booking->room?->name
            : $this->booking->room()->value('name');

        return [
            'booking_id' => $this->booking->id,
            'booking_code' => $this->booking->booking_code,
            'title' => $this->title,
            'message' => $this->message,
            'category' => $this->category,
            'status' => $this->booking->status,
            'room_name' => $roomName,
            'booking_date' => $this->booking->booking_date?->toDateString(),
            'url' => Route::has('bookings.show')
                ? route('bookings.show', $this->booking)
                : url('/bookings/' . $this->booking->id),
        ];
    }
}
