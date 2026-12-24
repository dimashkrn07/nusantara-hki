<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Support\PortalDummyData;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $featuredInnovations = array_slice(
            array_values(array_filter(PortalDummyData::innovations(), fn (array $item) => $item['is_featured'] && $item['is_published'])),
            0,
            3
        );

        return view('pages.home', [
            'profile' => PortalDummyData::profile(),
            'stats' => PortalDummyData::innovationStats(),
            'featuredInnovations' => $featuredInnovations,
            'latestNews' => array_slice(PortalDummyData::news(), 0, 3),
            'latestAnnouncements' => array_slice(PortalDummyData::announcements(), 0, 3),
            'studyProgramsPreview' => array_slice(PortalDummyData::studyPrograms(), 0, 4),
            'facilitiesPreview' => array_slice(PortalDummyData::facilities(), 0, 4),
        ]);
    }
}
