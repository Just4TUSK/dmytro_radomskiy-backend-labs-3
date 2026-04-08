<?php

namespace Database\Factories;

use App\Models\Subscriber;
use Illuminate\Database\Eloquent\Factories\Factory;

class SubscriptionFactory extends Factory
{
    public function definition(): array
    {
        return [
            'subscriber_id' => Subscriber::factory(),
            'service'       => $this->faker->randomElement(['email', 'sms', 'push', 'webhook']),
            'topic'         => $this->faker->randomElement(['news', 'promotions', 'updates', 'alerts']),
            'payload'       => $this->faker->optional()->passthrough([
                'message' => $this->faker->sentence(),
                'priority' => $this->faker->randomElement(['low', 'medium', 'high'])
            ]),
            'expired_at'    => $this->faker->optional(0.7)->dateTimeBetween('now', '+1 year'),
        ];
    }
}
