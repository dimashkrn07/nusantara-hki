<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AnnouncementController extends Controller
{
    public function index(Request $request): View
    {
        $announcements = Announcement::query()
            ->with('user')
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(5)
            ->withQueryString()
            ->through(fn (Announcement $announcement) => $announcement->toPublicArray());

        return view('pages.announcements.index', [
            'announcements' => $announcements,
        ]);
    }

    public function show(string $slug): View
    {
        $announcement = Announcement::query()
            ->with('user')
            ->where('slug', $slug)
            ->firstOrFail();

        return view('pages.announcements.show', [
            'announcement' => $announcement->toPublicArray(),
        ]);
    }
}
