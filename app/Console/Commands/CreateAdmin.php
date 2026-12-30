<?php

namespace App\Console\Commands;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;

use function Laravel\Prompts\password;
use function Laravel\Prompts\text;

class CreateAdmin extends Command
{
    protected $signature = 'club:admin {--name=} {--email=}';

    protected $description = 'Create an administrator account';

    public function handle(): int
    {
        $data = [
            'name' => $this->option('name') ?: text('Name', required: true),
            'email' => $this->option('email') ?: text('Email', required: true),
            'password' => password('Password (8 characters or more)', required: true),
        ];

        $check = Validator::make($data, ['name' => 'required|max:255', 'email' => 'required|email|unique:users', 'password' => 'required|min:8']);

        if ($check->fails()) {
            foreach ($check->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        User::create([...$data, 'role' => Role::Admin]);
        $this->info("Administrator {$data['email']} created.");

        return self::SUCCESS;
    }
}
