<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\YogaSit::query()->updateOrCreate(
            ['practice_name' => 'Practice 1'],
            [
                'practice_name' => 'Practice 1',
                'sat_on' => '2026-12-02',
                'teacher_name' => 'Teacher 1',
                'minutes' => 3,
                'breath_even' => true,
                'style' => 'hatha',
                'note' => 'Notes for note on record 1.'
            ]
        );
        \App\Models\YogaSit::query()->updateOrCreate(
            ['practice_name' => 'Practice 2'],
            [
                'practice_name' => 'Practice 2',
                'sat_on' => '2026-12-03',
                'teacher_name' => 'Teacher 2',
                'minutes' => 7,
                'breath_even' => false,
                'style' => 'ashtanga',
                'note' => 'Notes for note on record 2.'
            ]
        );
        \App\Models\YogaSit::query()->updateOrCreate(
            ['practice_name' => 'Practice 3'],
            [
                'practice_name' => 'Practice 3',
                'sat_on' => '2026-12-04',
                'teacher_name' => 'Teacher 3',
                'minutes' => 11,
                'breath_even' => true,
                'style' => 'japa',
                'note' => 'Notes for note on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'family',
                'place_name' => 'Yogashala Temple',
                'reach' => 'desk1@yoga-meditation-hindu.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Hinduism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'priest',
                'place_name' => 'Yogashala Temple',
                'reach' => 'desk2@yoga-meditation-hindu.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Hinduism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'volunteer',
                'place_name' => 'Yogashala Temple',
                'reach' => 'desk3@yoga-meditation-hindu.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Hinduism desk.',
            ]
        );
    }
}
