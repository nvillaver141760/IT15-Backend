<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SchoolDay;
use Carbon\Carbon;

class SchoolDaySeeder extends Seeder
{
    public function run(): void
    {
        $holidays = [
            '2024-01-01' => "New Year's Day",
            '2024-02-25' => 'EDSA Revolution Anniversary',
            '2024-04-09' => 'Araw ng Kagitingan',
            '2024-04-10' => 'Maundy Thursday',
            '2024-04-11' => 'Good Friday',
            '2024-05-01' => 'Labor Day',
            '2024-06-12' => 'Independence Day',
            '2024-08-21' => 'Ninoy Aquino Day',
            '2024-08-26' => 'National Heroes Day',
            '2024-11-01' => "All Saints' Day",
            '2024-11-30' => 'Bonifacio Day',
            '2024-12-25' => 'Christmas Day',
            '2024-12-30' => 'Rizal Day',
        ];

        $events = [
            '2024-02-14' => 'Valentines Day Event',
            '2024-03-15' => 'Science Fair',
            '2024-05-15' => 'Sports Fest',
            '2024-07-04' => 'University Day',
            '2024-09-20' => 'Linggo ng Wika',
            '2024-10-31' => 'Halloween Event',
        ];

        $current = Carbon::create(2024, 1, 1);
        $end     = Carbon::create(2024, 12, 31);

        while ($current->lte($end)) {
            $dateStr   = $current->format('Y-m-d');
            $dayOfWeek = $current->dayOfWeek;

            if (isset($holidays[$dateStr])) {
                SchoolDay::create([
                    'date'             => $dateStr,
                    'type'             => 'holiday',
                    'event_name'       => $holidays[$dateStr],
                    'attendance_count' => 0,
                ]);
            } elseif (isset($events[$dateStr])) {
                SchoolDay::create([
                    'date'             => $dateStr,
                    'type'             => 'event',
                    'event_name'       => $events[$dateStr],
                    'attendance_count' => rand(400, 500),
                ]);
            } elseif ($dayOfWeek >= 1 && $dayOfWeek <= 5) {
                SchoolDay::create([
                    'date'             => $dateStr,
                    'type'             => 'school_day',
                    'event_name'       => null,
                    'attendance_count' => rand(350, 490),
                ]);
            }

            $current->addDay();
        }
    }
}