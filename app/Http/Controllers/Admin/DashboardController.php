<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\Faq;
use App\Models\FileManager;
use App\Models\PortfolioProject;
use App\Models\Service;
use App\Models\Testimonial;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'counts' => [
                'services' => Service::count(),
                'projects' => PortfolioProject::count(),
                'testimonials' => Testimonial::count(),
                'faqs' => Faq::count(),
                'files' => FileManager::count(),
                'unreadMessages' => ContactMessage::where('status', 'unread')->count(),
            ],
            'recentMessages' => ContactMessage::latest()->limit(6)->get(),
            'recentProjects' => PortfolioProject::with('category')->latest()->limit(5)->get(),
            'statusCounts' => [
                'activeServices' => Service::where('status', true)->count(),
                'activeProjects' => PortfolioProject::where('status', true)->count(),
                'featuredProjects' => PortfolioProject::where('featured', true)->count(),
                'repliedMessages' => ContactMessage::where('status', 'replied')->count(),
            ],
        ]);
    }
}
