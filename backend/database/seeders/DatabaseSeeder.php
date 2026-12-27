<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * Order matters: roles/permissions and departments must exist before demo users are created.
     */
    public function run(): void
    {
        $this->call([
            RolePermissionSeeder::class,
            SystemConfigSeeder::class,
            DemoUserSeeder::class,
            TicketSeeder::class,
        ]);
    }
}
