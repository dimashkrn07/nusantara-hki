<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\StudyProgram;
use Illuminate\View\View;

class StudyProgramController extends Controller
{
    public function index(): View
    {
        $programs = StudyProgram::query()
            ->withCount('publishedInnovations as innovations_count')
            ->orderBy('id')
            ->get();

        return view('pages.study-programs.index', [
            'programs' => $programs,
        ]);
    }
}
