<?php

namespace Database\Seeders;

use App\Models\Subscriber;
use App\Models\Subscription;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Subscriber::factory(10)
            ->has(Subscription::factory(3))
            ->create();
    }
}
