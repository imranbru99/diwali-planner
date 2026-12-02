<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\DiwaliPlan::query()->updateOrCreate(
            ['house_name' => 'House 1'],
            [
                'house_name' => 'House 1',
                'puja_on' => '2026-12-02 07:30',
                'lamp_count' => 3,
                'guests' => 'Guests 1',
                'rangoli' => true,
                'sweets' => 'Sweets 1',
                'note' => 'Notes for note on record 1.'
            ]
        );
        \App\Models\DiwaliPlan::query()->updateOrCreate(
            ['house_name' => 'House 2'],
            [
                'house_name' => 'House 2',
                'puja_on' => '2026-12-03 08:30',
                'lamp_count' => 7,
                'guests' => 'Guests 2',
                'rangoli' => false,
                'sweets' => 'Sweets 2',
                'note' => 'Notes for note on record 2.'
            ]
        );
        \App\Models\DiwaliPlan::query()->updateOrCreate(
            ['house_name' => 'House 3'],
            [
                'house_name' => 'House 3',
                'puja_on' => '2026-12-04 09:30',
                'lamp_count' => 11,
                'guests' => 'Guests 3',
                'rangoli' => true,
                'sweets' => 'Sweets 3',
                'note' => 'Notes for note on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'family',
                'place_name' => 'Deepavalihome Temple',
                'reach' => 'desk1@diwali-planner.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Hinduism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'priest',
                'place_name' => 'Deepavalihome Temple',
                'reach' => 'desk2@diwali-planner.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Hinduism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'volunteer',
                'place_name' => 'Deepavalihome Temple',
                'reach' => 'desk3@diwali-planner.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Hinduism desk.',
            ]
        );
    }
}
