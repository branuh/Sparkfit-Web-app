<?php

namespace Database\Seeders;

use App\Models\Pillar;
use Illuminate\Database\Seeder;

class PillarSeeder extends Seeder
{
    public function run(): void
    {
        $pillars = [
            ['name' => 'Physical',  'slug' => 'physical',  'color' => '#22C55E', 'icon' => 'bi-heart-pulse'],
            ['name' => 'Mental',    'slug' => 'mental',    'color' => '#8B5CF6', 'icon' => 'bi-book'],
            ['name' => 'Financial', 'slug' => 'financial', 'color' => '#F59E0B', 'icon' => 'bi-cash-coin'],
            ['name' => 'Social',    'slug' => 'social',    'color' => '#3B82F6', 'icon' => 'bi-people'],
        ];

        foreach ($pillars as $pillar) {
            Pillar::updateOrCreate(['slug' => $pillar['slug']], $pillar);
        }
    }
}