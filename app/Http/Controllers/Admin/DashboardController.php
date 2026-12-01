<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use App\Models\Project;
use App\Models\Service;
use App\Models\Testimonial;
use App\Models\Milestone;
use App\Models\Banner;
use App\Models\Widget;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalContacts = Contact::count();
        $unreadContacts = Contact::where('is_read', 0)->count();
        $totalProjects = Project::count();
        $activeProjects = Project::where('is_active', 1)->count();
        $totalServices = Service::count();
        $activeServices = Service::where('is_active', 1)->count();
        $totalTestimonials = Testimonial::count();
        $totalMilestones = Milestone::count();
        $totalBanners = Banner::where('is_active', 1)->count();
        $totalWidgets = Widget::count();

        $recentContacts = Contact::latest()->take(8)->get();

        // Monthly trends for contacts (last 6 months)
        $monthlyContacts = Contact::select(
                DB::raw('DATE_FORMAT(created_at, "%Y-%m") as ym'),
                DB::raw('DATE_FORMAT(created_at, "%b %Y") as label'),
                DB::raw('COUNT(*) as count')
            )
            ->groupBy('ym', 'label')
            ->orderBy('ym', 'asc')
            ->take(6)
            ->get();

        if ($monthlyContacts->isEmpty()) {
            $monthlyLabels = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'];
            $monthlyData = [5, 12, 19, 25, 30, $totalContacts];
        } else {
            $monthlyLabels = $monthlyContacts->pluck('label')->toArray();
            $monthlyData = $monthlyContacts->pluck('count')->toArray();
        }

        // Project Types distribution
        $projectTypes = Project::select('project_type', DB::raw('count(*) as total'))
            ->groupBy('project_type')
            ->pluck('total', 'project_type')
            ->toArray();

        return view('admin.dashboard', compact(
            'totalContacts',
            'unreadContacts',
            'totalProjects',
            'activeProjects',
            'totalServices',
            'activeServices',
            'totalTestimonials',
            'totalMilestones',
            'totalBanners',
            'totalWidgets',
            'recentContacts',
            'monthlyLabels',
            'monthlyData',
            'projectTypes'
        ));
    }
}
