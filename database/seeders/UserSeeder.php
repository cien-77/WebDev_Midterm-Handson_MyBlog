<?php

namespace Database\Seeders;

use App\Models\Status;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $activeId = Status::where('name', 'Active')->value('id');
        $inactiveId = Status::where('name', 'Inactive')->value('id');

        $samples = [
            ['name' => 'Alice Santos', 'email' => 'alice@example.com', 'status_id' => $activeId],
            ['name' => 'Ben Reyes', 'email' => 'ben@example.com', 'status_id' => $activeId],
            ['name' => 'Clara Cruz', 'email' => 'clara@example.com', 'status_id' => $inactiveId],
            ['name' => 'Dan Torres', 'email' => 'dan@example.com', 'status_id' => $activeId],
        ];

        foreach ($samples as $sample) {
            User::withTrashed()->firstOrCreate(
                ['email' => $sample['email']],
                [
                    'name' => $sample['name'],
                    'status_id' => $sample['status_id'],
                ]
            );
        }
    }
}
