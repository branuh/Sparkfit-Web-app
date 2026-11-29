<?php

namespace Database\Seeders;

use App\Models\ActivityType;
use App\Models\Pillar;
use Illuminate\Database\Seeder;

class ActivityTypeSeeder extends Seeder
{
    public function run(): void
    {
        // pillar slug => list of [name, unit, icon, xp per unit]
        $activities = [
            'physical' => [
                ['Run',    'minutes', 'bi-lightning-charge', 2],
                ['Gym',    'minutes', 'bi-trophy',           2],
                ['Walk',   'minutes', 'bi-person-walking',   1],
                ['Sleep',  'hours',   'bi-moon-stars',       5],
            ],
            'mental' => [
                ['Reading',    'pages',   'bi-book',         1],
                ['Meditation', 'minutes', 'bi-stars',        2],
                ['Journaling', 'minutes', 'bi-journal-text', 1],
            ],
            'financial' => [
                ['Saving',        'times',   'bi-piggy-bank',  10],
                ['Budget review', 'reviews', 'bi-calculator',  15],
            ],
            'social' => [
                ['Call',           'minutes',  'bi-telephone',  1],
                ['Meetup',         'meetups',  'bi-cup-hot',   20],
                ['New connection', 'people',   'bi-person-plus', 15],
            ],
        ];

        foreach ($activities as $slug => $list) {
            $pillar = Pillar::where('slug', $slug)->first();

            // Skip quietly if the pillar isn't in the database
            if (! $pillar) {
                continue;
            }

            foreach ($list as [$name, $unit, $icon, $xp]) {
                ActivityType::updateOrCreate(
                    ['pillar_id' => $pillar->id, 'name' => $name],
                    ['unit' => $unit, 'icon' => $icon, 'xp_per_unit' => $xp]
                );
            }
        }
    }
}