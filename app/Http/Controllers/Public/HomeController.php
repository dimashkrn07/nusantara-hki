<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Facility;
use App\Models\Innovation;
use App\Models\News;
use App\Models\PortalProfile;
use App\Models\StudyProgram;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $featuredInnovations = Innovation::query()
            ->published()
            ->featured()
            ->with('studyProgram')
            ->orderBy('id')
            ->take(3)
            ->get()
            ->map(fn (Innovation $innovation) => $innovation->toPublicArray())
            ->all();

        $latestNews = News::query()
            ->published()
            ->with('user')
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->take(3)
            ->get()
            ->map(fn (News $article) => $article->toPublicArray())
            ->all();

        $latestAnnouncements = Announcement::query()
            ->with('user')
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->take(3)
            ->get()
            ->map(fn (Announcement $announcement) => $announcement->toPublicArray())
            ->all();

        return view('pages.home', [
            'profile' => PortalProfile::currentArray(),
            'stats' => Innovation::publicStats(),
            'featuredInnovations' => $featuredInnovations,
            'latestNews' => $latestNews,
            'latestAnnouncements' => $latestAnnouncements,
            'studyProgramsPreview' => StudyProgram::query()->orderBy('id')->take(4)->get(),
            'facilitiesPreview' => Facility::query()->orderBy('id')->take(4)->get(),
        ]);
    }
}
