<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Customer;

use App\Models\Plan;
use App\Models\Subscription;
class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);
    
    $plans = collect([
    ['name' => 'Gratuit', 'price_cents' => 0],
    ['name' => 'Pro', 'price_cents' => 1900],
    ['name' => 'Business', 'price_cents' => 4900],

])->map(fn ($plan) => Plan::create($plan));

Customer::factory(50)->create()->each(function (Customer $customer) use ($plans) {
    $start = now()->subDays(rand(1, 365));
    $canceled = rand(1, 100) <= 20;

Subscription::create([

        'customer_id' => $customer->id,
        'plan_id' => $plans->random()->id,
        'status' => $canceled ? 'canceled' : 'active',
        'started_at' => $start,
        'canceled_at' => $canceled ? fake()->dateTimeBetween($start, 'now') : null,
 ]);

});
    }
}
