<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Support\PortalDummyData;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function index(): View
    {
        return view('pages.profile', [
            'profile' => PortalDummyData::profile(),
            'studyProgramCount' => count(PortalDummyData::studyPrograms()),
            'facilityCount' => count(PortalDummyData::facilities()),
            'stats' => PortalDummyData::innovationStats(),
        ]);
    }
}
