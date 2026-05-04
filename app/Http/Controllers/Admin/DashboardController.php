<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Skill;
use App\Models\Service;
use App\Models\Message;
use App\Models\Profile;
use App\Models\HeroSection;
use App\Models\SiteSetting;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'projects'        => Project::count(),
            'active_projects' => Project::where('status', 'active')->count(),
            'skills'          => Skill::count(),
            'services'        => Service::count(),
            'active_services' => Service::where('status', 1)->count(),
            'messages'        => Message::count(),
            'unread_messages' => Message::where('status', 'unread')->count(),
            'replied_messages' => Message::where('status', 'replied')->count(),
        ];

        $recentMessages = Message::latest()->take(5)->get();
        $recentProjects = Project::latest()->take(4)->get();
        $profile        = Profile::first();
        $settings       = SiteSetting::first();
        $heroActive     = HeroSection::where('is_active', 1)->first();

        return view('admin.dashboard', compact(
            'stats',
            'recentMessages',
            'recentProjects',
            'profile',
            'settings',
            'heroActive'
        ));
    }
}
