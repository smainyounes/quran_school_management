<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Models\ClubSetting;
use App\Models\Level;
use App\Models\User;
use Illuminate\Database\Seeder;

/** What a new installation needs. Sample people come from DemoSeeder. */
/** What every new installation needs, production included. Invented people are only in DemoSeeder. */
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

        // Only while there is none: seeding again must not bring back a known password
        if (! User::where('role', Role::Admin)->exists()) {
            $this->call(AdminSeeder::class);
        }
    }
}
