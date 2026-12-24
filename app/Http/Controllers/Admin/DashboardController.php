<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Facility;
use App\Models\Innovation;
use App\Models\News;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $statusCounts = [];

        foreach (Innovation::IP_STATUSES as $status) {
            $statusCounts[$status] = Innovation::query()->where('ip_status', $status)->count();
        }

        return view('admin.dashboard', [
            'totalInnovations' => Innovation::query()->count(),
            'statusCounts' => $statusCounts,
            'publishedInnovations' => Innovation::query()->where('is_published', true)->count(),
            'featuredInnovations' => Innovation::query()->where('is_featured', true)->count(),
            'newsCount' => News::query()->count(),
            'publishedNewsCount' => News::query()->published()->count(),
            'announcementCount' => Announcement::query()->count(),
            'studyProgramCount' => StudyProgram::query()->count(),
            'facilityCount' => Facility::query()->count(),
            'userCount' => User::query()->count(),
            'recentInnovations' => Innovation::query()->with('studyProgram')->latest('id')->take(5)->get(),
            'recentNews' => News::query()->with('user')->latest('id')->take(5)->get(),
        ]);
    }
}
