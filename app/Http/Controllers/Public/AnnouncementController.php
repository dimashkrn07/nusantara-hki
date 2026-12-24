<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Support\PortalDummyData;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\View\View;

class AnnouncementController extends Controller
{
    public function index(Request $request): View
    {
        $all = PortalDummyData::announcements();
        $perPage = 5;
        $currentPage = max(1, (int) $request->query('page', 1));

        $announcements = new LengthAwarePaginator(
            array_slice($all, ($currentPage - 1) * $perPage, $perPage),
            count($all),
            $perPage,
            $currentPage,
            [
                'path' => $request->url(),
                'query' => $request->query(),
            ]
        );

        return view('pages.announcements.index', [
            'announcements' => $announcements,
        ]);
    }

    public function show(string $slug): View
    {
        $announcement = collect(PortalDummyData::announcements())->first(
            fn (array $item) => $item['slug'] === $slug
        );

        abort_if(! $announcement, 404);

        return view('pages.announcements.show', [
            'announcement' => $announcement,
        ]);
    }
}
