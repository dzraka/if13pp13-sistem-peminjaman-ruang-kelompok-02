<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Room;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\LazyCollection;

class BookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $filePath = database_path('Data Seeder Peminjaman Ruangan.csv');

        if (! file_exists($filePath)) {
            $this->command->error("CSV file not found at: {$filePath}");

            return;
        }

        LazyCollection::make(function () use ($filePath) {
            $handle = fopen($filePath, 'r');
            $header = fgetcsv($handle, 1000, ',');

            if ($header === false) {
                fclose($handle);

                return;
            }

            while (($row = fgetcsv($handle, 1000, ',')) !== false) {
                yield array_combine($header, $row);
            }

            fclose($handle);
        })->chunk(1000)->each(function ($chunk) {
            foreach ($chunk as $row) {
                $user = User::query()->where('email', $row['user_email'])->first();
                $room = Room::query()->where('name', $row['room_name'])->first();

                if ($user === null || $room === null) {
                    $this->command->warn("Skipping booking '{$row['activity_name']}': user or room not found.");

                    continue;
                }

                $booking = Booking::create([
                    'user_id' => $user->id,
                    'room_id' => $room->id,
                    'activity_name' => $row['activity_name'],
                    'activity_description' => $row['activity_description'],
                    'start_date' => $row['start_date'],
                    'end_date' => $row['end_date'],
                    'start_time' => $row['start_time'],
                    'end_time' => $row['end_time'],
                    'participant_count' => (int) $row['participant_count'],
                    'document_path' => $row['document_path'],
                    'applicant_note' => $row['applicant_note'] !== '' ? $row['applicant_note'] : null,
                    'rejection_note' => $row['rejection_note'] !== '' ? $row['rejection_note'] : null,
                    'status' => $row['status'],
                ]);

                $admin = User::query()->where('role', 'admin')->first();
                $changedBy = in_array($row['status'], ['approved', 'rejected'], true)
                    ? ($admin?->id ?? $user->id)
                    : $user->id;

                DB::table('status_histories')->insert([
                    'booking_id' => $booking->id,
                    'changed_by' => $changedBy,
                    'prev_status' => null,
                    'new_status' => 'pending',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                if ($row['status'] !== 'pending') {
                    DB::table('status_histories')->insert([
                        'booking_id' => $booking->id,
                        'changed_by' => $changedBy,
                        'prev_status' => 'pending',
                        'new_status' => $row['status'],
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        });
    }
}
