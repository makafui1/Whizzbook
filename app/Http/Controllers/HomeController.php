<?php

namespace App\Http\Controllers;

use App\Models\SiteContent;
use App\Models\Service;
use App\Models\Announcement;

class HomeController extends Controller
{
    public function index()
    {
        $content = SiteContent::pluck('value', 'key');

        $services = Service::where('is_active', true)
            ->orderBy('name')
            ->get();

        $announcements = Announcement::where('is_published', true)
            ->latest()
            ->take(5)
            ->get();

        return view('home', compact(
            'content',
            'services',
            'announcements'
        ));
    }
}