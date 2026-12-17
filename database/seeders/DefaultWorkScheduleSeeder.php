<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Carbon\Carbon;
use App\Models\DefaultWorkSchedule;

class DefaultWorkScheduleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DefaultWorkSchedule::create([
            'KeySchedule'=> 'AM',
            'StartTime' => Carbon::create(1901, 1, 1, 7, 0, 0),
            'EndTime'=>Carbon::create(1901, 1, 1, 16, 0, 0),
            'GracePeriodMins'=>30,
            'isActive' => 1,
        ]);
        DefaultWorkSchedule::create([
            'KeySchedule'=>'PM',
            'StartTime' => Carbon::create(1901, 1, 1, 19, 0, 0),
            'EndTime'=> Carbon::create(1901, 1, 1, 4, 0, 0),
            'GracePeriodMins'=>30,
            'isActive' => 1,
        ]);
    }
}
