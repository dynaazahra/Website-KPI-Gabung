<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            MaturityLevelSeeder::class,
            SubAreaSeeder::class,
            UnitSeeder::class,
            UnitUserSeeder::class,
        ]);

        $this->call([
            KpiIndicatorSeeder::class,
        ]);

         $this->call([
            KpiAssessmentCriterionSeeder::class,
        ]);
    }
}