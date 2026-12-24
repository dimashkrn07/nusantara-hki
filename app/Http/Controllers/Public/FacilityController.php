<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Facility;
use Illuminate\View\View;

class FacilityController extends Controller
{
    public function index(): View
    {
        return view('pages.facilities.index', [
            'facilities' => Facility::query()->orderBy('id')->get(),
        ]);
    }
}
