<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Testing\Fakes\Fake;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
           'title'=>fake()->paragraph(1),
           'description'=>fake()->text(30),
           'price'=>fake()->numberBetween(500,1000),
           'code'=>str_replace("","",strtolower(fake()->unique()->text(16))),
           'image'=>"https://placehold.co/600x400"
           ,
        ];
    }
}
