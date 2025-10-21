<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\AboutSection;
use App\Models\AboutFeature;

class AboutSectionSeeder extends Seeder
{
    public function run(): void
    {
       AboutSection::create([
            'title' => 'Our Story',
            'subtitle' => 'Crafting innovative solutions since 2010',
            'description' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Proin vel mauris in magna fringilla finibus. Suspendisse potenti. Integer ut fringilla mi, a aliquam risus. Maecenas ac nibh magna. Aenean fringilla lobortis ex, sit amet iaculis eros facilisis nec.',
            'image' => 'about/about-portrait-7.webp', // path relative to storage/app/public
            'features' => [
                [
                    'icon' => 'bi bi-award',
                    'title' => 'Mission',
                    'description' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit.'
                ],
                [
                    'icon' => 'bi bi-award',
                    'title' => 'Vision',
                    'description' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit.'
                ],
                [
                    'icon' => 'bi bi-award',
                    'title' => 'Excellence',
                    'description' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit.'
                ],
                [
                    'icon' => 'bi bi-lightbulb',
                    'title' => 'Innovation',
                    'description' => 'Proin vel mauris in magna fringilla finibus.'
                ],
                [
                    'icon' => 'bi bi-people',
                    'title' => 'Community',
                    'description' => 'Suspendisse potenti. Integer ut fringilla mi.'
                ],
                [
                    'icon' => 'bi bi-graph-up-arrow',
                    'title' => 'Growth',
                    'description' => 'Maecenas ac nibh magna. Aenean fringilla lobortis ex.'
                ],
            ]
        ]);
    }
}
