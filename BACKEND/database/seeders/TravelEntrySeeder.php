<?php

namespace Database\Seeders;

use App\Models\TravelEntry;
use Illuminate\Database\Seeder;

class TravelEntrySeeder extends Seeder
{
    public function run(): void
    {
        $entries = [
            ['title' => 'ليلة تحت النجوم', 'location' => 'وادي رم، الأردن', 'date' => '2026-10-16'],
            ['title' => 'جولة في المدينة الوردية', 'location' => 'البتراء، الأردن', 'date' => '2026-09-12'],
            ['title' => 'صباح على البوسفور', 'location' => 'إسطنبول، تركيا', 'date' => '2026-08-24'],
        ];

        foreach ($entries as $entry) {
            TravelEntry::firstOrCreate($entry);
        }
    }
}
