<?php

namespace Database\Seeders;

use App\Models\Reward;
use App\Support\SampleData;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        foreach (SampleData::rewards() as $item) {
            Reward::create(
                Arr::only($item, ['name', 'cost', 'stock', 'active', 'icon', 'color'])
            );
        }

        Reward::factory(15)->create();
    }
}
