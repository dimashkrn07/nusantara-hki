<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Support\PortalDummyData;
use Illuminate\View\View;

class StudyProgramController extends Controller
{
    public function index(): View
    {
        $innovations = PortalDummyData::innovations();
        $programs = array_map(function (array $program) use ($innovations) {
            $program['innovations_count'] = count(array_filter(
                $innovations,
                fn (array $item) => $item['study_program_id'] === $program['id'] && $item['is_published']
            ));

            return $program;
        }, PortalDummyData::studyPrograms());

        return view('pages.study-programs.index', [
            'programs' => $programs,
        ]);
    }
}
