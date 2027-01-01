<?php

namespace App\Console\Commands;

use App\Models\Circle;
use App\Models\Student;
use App\Models\User;
use Database\Seeders\TestAccountsSeeder;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class RemoveTestAccounts extends Command
{
    protected $signature = 'club:remove-test-accounts';

    protected $description = 'Delete the test teacher, the test circle and its invented students';

    public function handle(): int
    {
        DB::transaction(function () {
            $circles = Circle::where('is_test', true)->pluck('id');
            Student::whereIn('circle_id', $circles)->get()->each->delete();
            Circle::whereIn('id', $circles)->delete();
            User::where('email', TestAccountsSeeder::TEACHER)->get()->each->delete();
        });
        $this->info('Test accounts removed.');

        return self::SUCCESS;
    }
}
