<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Support\PortalDummyData;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\View\View;

class InnovationController extends Controller
{
    public function index(Request $request): View
    {
        $all = array_values(array_filter(
            PortalDummyData::innovations(),
            fn (array $item) => $item['is_published']
        ));

        $search = trim((string) $request->query('q', ''));
        $status = trim((string) $request->query('status', ''));
        $ipType = trim((string) $request->query('jenis', ''));
        $year = trim((string) $request->query('tahun', ''));

        $filtered = array_values(array_filter($all, function (array $item) use ($search, $status, $ipType, $year) {
            if ($search !== '') {
                $needle = mb_strtolower($search);
                $haystack = mb_strtolower($item['title'].' '.$item['inventors'].' '.$item['study_program_name']);
                if (! str_contains($haystack, $needle)) {
                    return false;
                }
            }

            if ($status !== '' && $item['ip_status'] !== $status) {
                return false;
            }

            if ($ipType !== '' && $item['ip_type'] !== $ipType) {
                return false;
            }

            if ($year !== '' && (string) $item['year'] !== $year) {
                return false;
            }

            return true;
        }));

        $perPage = 9;
        $currentPage = max(1, (int) $request->query('page', 1));
        $offset = ($currentPage - 1) * $perPage;
        $pageItems = array_slice($filtered, $offset, $perPage);

        $innovations = new LengthAwarePaginator(
            $pageItems,
            count($filtered),
            $perPage,
            $currentPage,
            [
                'path' => $request->url(),
                'query' => $request->query(),
            ]
        );

        $years = array_values(array_unique(array_map(fn (array $item) => $item['year'], $all)));
        rsort($years);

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
        $all = PortalDummyData::innovations();
        $innovation = collect($all)->first(
            fn (array $item) => $item['slug'] === $slug && $item['is_published']
        );

        abort_if(! $innovation, 404);

        $related = collect($all)
            ->filter(fn (array $item) => $item['slug'] !== $slug && $item['is_published'])
            ->sortByDesc(fn (array $item) => ($item['category'] === $innovation['category'] ? 2 : 0) + ($item['ip_status'] === $innovation['ip_status'] ? 1 : 0))
            ->take(3)
            ->values()
            ->all();

        return view('pages.innovations.show', [
            'innovation' => $innovation,
            'relatedInnovations' => $related,
        ]);
    }
}
