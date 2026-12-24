<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Facility;
use App\Models\Innovation;
use App\Models\PortalProfile;
use App\Models\StudyProgram;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function index(): View
    {
        return view('pages.profile', [
            'profile' => PortalProfile::currentArray(),
            'studyProgramCount' => StudyProgram::query()->count(),
            'facilityCount' => Facility::query()->count(),
            'stats' => Innovation::publicStats(),
        ]);
    }
}
