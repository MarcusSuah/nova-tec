<?php

namespace App\Http\Controllers;

use App\Models\AboutSection;
use App\Models\HeroSection;
use App\Models\Setting;
use App\Models\StatsSection;

class HomeController extends Controller
{
    public function index()
    {
        $settings = Setting::getSettings();
        $heroSection = HeroSection::orderBy('created_at', 'desc')->first();

        $statsSections = StatsSection::where('is_active', true)->get();
        $aboutSection = AboutSection::get()

            ->first();

        return view('home', compact(
            'settings',
            'heroSection',
            'statsSections',
            'aboutSection'
        ));
    }
}
