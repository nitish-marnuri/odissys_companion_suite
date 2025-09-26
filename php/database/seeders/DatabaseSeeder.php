<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // StaffHubDemoSeeder already invokes RoleScenarioSeeder internally.
        $this->call(StaffHubDemoSeeder::class);
    }
}
