<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Support\PortalDummyData;
use Illuminate\View\View;

class FacilityController extends Controller
{
    public function index(): View
    {
        return view('pages.facilities.index', [
            'facilities' => PortalDummyData::facilities(),
        ]);
    }
}
