# Entity Relationship Diagram (ERD) — SIMRU FK UNSOED

```mermaid
erDiagram
    users ||--o{ bookings : "mengajukan (user_id)"
    users ||--o{ bookings : "menyetujui (approved_by)"
    users ||--o{ booking_logs : "mencatat (user_id)"
    users ||--o{ room_unavailabilities : "membuat (created_by)"

    buildings ||--o{ rooms : "memiliki"
    rooms ||--o{ room_facility : "memiliki"
    facilities ||--o{ room_facility : "dimiliki"
    rooms ||--o{ room_unavailabilities : "diblokir/maintenance"
    rooms ||--o{ bookings : "dipesan"
    rooms ||--o{ room_slot_reservations : "dikunci"

    bookings ||--o{ booking_time_slots : "memilih"
    time_slots ||--o{ booking_time_slots : "dipilih"
    bookings ||--o{ room_slot_reservations : "menahan"
    time_slots ||--o{ room_slot_reservations : "dikunci"
    bookings ||--o{ booking_logs : "riwayat_status"
```

## Ringkasan Tabel & Constraint Kunci

1. **`users`**: `id`, `name`, `identity_number` (nullable unique), `email` (unique), `password`, `role` (`admin`|`dosen_staff`|`mahasiswa`), `unit`, `phone`, `is_active`, `timestamps`.
2. **`buildings`**: `id`, `name`, `code` (unique), `description`, `address`, `floors`, `is_active`, `timestamps`.
3. **`rooms`**: `id`, `building_id` (FK), `code` (unique), `name`, `floor`, `capacity`, `room_type`, `description`, `image`, `status` (`active`|`maintenance`|`inactive`), `timestamps`.
4. **`facilities`**: `id`, `name` (unique), `icon`, `description`, `timestamps`.
5. **`room_facility`**: `id`, `room_id` (FK), `facility_id` (FK), `quantity`, `notes`, `UNIQUE(room_id, facility_id)`.
6. **`time_slots`**: `id`, `name`, `start_time`, `end_time`, `is_active`, `sort_order`, `timestamps`.
7. **`bookings`**: `id`, `booking_code` (unique), `user_id` (FK), `room_id` (FK), `booking_date`, `activity_name`, `participant_count`, `purpose`, `notes`, `status`, `rejection_reason`, `cancellation_reason`, `approved_by` (FK nullable), `approved_at`, `cancelled_at`, `timestamps`.
8. **`booking_time_slots`**: `id`, `booking_id` (FK), `time_slot_id` (FK), `UNIQUE(booking_id, time_slot_id)`.
9. **`room_slot_reservations`**: `id`, `room_id` (FK), `booking_date`, `time_slot_id` (FK), `booking_id` (FK), `UNIQUE(room_id, booking_date, time_slot_id)`.
10. **`room_unavailabilities`**: `id`, `room_id` (FK), `start_date`, `end_date`, `start_time` (nullable), `end_time` (nullable), `type`, `reason`, `created_by` (FK), `timestamps`.
11. **`booking_logs`**: `id`, `booking_id` (FK), `user_id` (FK nullable), `old_status` (nullable), `new_status`, `description`, `timestamps`.
12. **`notifications`**: Tabel standar database notifications Laravel (`uuid id`, `type`, `notifiable`, `data`, `read_at`, `timestamps`).
13. **`settings`**: `id`, `key` (unique), `value`, `type`, `group`, `label`, `description`, `timestamps`.
