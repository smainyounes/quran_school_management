<?php

namespace Database\Seeders;

use App\Models\ClubSetting;
use App\Models\Level;
use Illuminate\Database\Seeder;

/** What a new installation needs. Sample people come from DemoSeeder. */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (! ClubSetting::exists()) {
            ClubSetting::create(ClubSetting::defaults());
        }

        foreach (range(1, 5) as $n) {
            Level::firstOrCreate(['name' => "المستوى $n"]);
        }
    }
}
