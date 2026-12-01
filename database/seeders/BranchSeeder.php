<?php

namespace Database\Seeders;

use App\Models\Branch\Branch;
use Illuminate\Database\Seeder;

class BranchSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Branch::factory(3)->create();
    }
}
