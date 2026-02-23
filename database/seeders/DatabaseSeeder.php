<?php

namespace Database\Seeders;

use App\Models\User;
use Database\Seeders\Meeting\MeetingSeeder;
use Database\Seeders\Organization\OrganizationSeeder;
use Database\Seeders\Permission\PermissionSeeder;
use Database\Seeders\User\UserMeetingSeeder;
use Database\Seeders\User\UserSeeder;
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
        $this->call(OrganizationSeeder::class);
        $this->call(UserSeeder::class);
        $this->call(PermissionSeeder::class);
    }
}
