<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\User;
use App\Models\WorkLog;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

//        User::factory()->create([
//            'name' => 'Test User',
//            'email' => 'test@example.com',
//        ]);
        // 1. Users
        $users = User::factory(5)->create();

        // 2. Projects
        $projects = Project::factory(3)->create();

        // 3. WorkLogs (поврзани)
        WorkLog::factory(30)->make()->each(function ($workLog) use ($users, $projects) {
            $workLog->user_id = $users->random()->id;
            $workLog->project_id = $projects->random()->id;

            // ако е approved/rejected → додај approver
            if ($workLog->status !== 'pending') {
                $workLog->approved_by = $users->random()->id;
            }

            $workLog->save();
        });
    }
}
