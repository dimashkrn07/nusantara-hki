<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Innovation;
use App\Support\PortalDummyData;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InnovationController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $status = trim((string) $request->query('status', ''));
        $ipType = trim((string) $request->query('jenis', ''));
        $year = trim((string) $request->query('tahun', ''));

        $innovations = Innovation::query()
            ->published()
            ->with('studyProgram')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($inner) use ($search) {
                    $inner->where('title', 'like', '%'.$search.'%')
                        ->orWhere('inventors', 'like', '%'.$search.'%')
                        ->orWhereHas('studyProgram', fn ($program) => $program->where('name', 'like', '%'.$search.'%'));
                });
            })
            ->when(
                in_array($status, Innovation::IP_STATUSES, true),
                fn ($query) => $query->where('ip_status', $status)
            )
            ->when(
                in_array($ipType, Innovation::IP_TYPES, true),
                fn ($query) => $query->where('ip_type', $ipType)
            )
            ->when($year !== '' && is_numeric($year), fn ($query) => $query->where('year', (int) $year))
            ->orderByDesc('year')
            ->orderBy('id')
            ->paginate(9)
            ->withQueryString()
            ->through(fn (Innovation $innovation) => $innovation->toPublicArray());

        $years = Innovation::query()
            ->published()
            ->select('year')
            ->distinct()
            ->orderByDesc('year')
            ->pluck('year')
            ->all();

        $activeFilterCount = collect([$search, $status, $ipType, $year])
            ->filter(fn (string $value) => $value !== '')
            ->count();

        return view('pages.innovations.index', [
            'innovations' => $innovations,
            'statusOptions' => PortalDummyData::ipStatusOptions(),
            'ipTypeOptions' => PortalDummyData::ipTypeOptions(),
            'yearOptions' => $years,
            'filters' => [
                'q' => $search,
                'status' => $status,
                'jenis' => $ipType,
                'tahun' => $year,
            ],
            'activeFilterCount' => $activeFilterCount,
        ]);
    }

    public function show(string $slug): View
    {
        $innovation = Innovation::query()
            ->published()
            ->with('studyProgram')
            ->where('slug', $slug)
            ->firstOrFail();

        $related = Innovation::query()
            ->published()
            ->with('studyProgram')
            ->where('id', '!=', $innovation->id)
            ->get()
            ->sortByDesc(fn (Innovation $item) => ($item->category === $innovation->category ? 2 : 0) + ($item->ip_status === $innovation->ip_status ? 1 : 0))
            ->take(3)
            ->map(fn (Innovation $item) => $item->toPublicArray())
            ->values()
            ->all();

        return view('pages.innovations.show', [
            'innovation' => $innovation->toPublicArray(),
            'relatedInnovations' => $related,
        ]);
    }
}
