<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Support\PortalDummyData;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\View\View;

class NewsController extends Controller
{
    public function index(Request $request): View
    {
        $all = array_values(array_filter(
            PortalDummyData::news(),
            fn (array $item) => $item['status'] === 'published'
        ));

        $search = trim((string) $request->query('q', ''));
        $filtered = $search === ''
            ? $all
            : array_values(array_filter($all, fn (array $item) => str_contains(mb_strtolower($item['title'].' '.$item['excerpt']), mb_strtolower($search))));

        $perPage = 6;
        $currentPage = max(1, (int) $request->query('page', 1));
        $news = new LengthAwarePaginator(
            array_slice($filtered, ($currentPage - 1) * $perPage, $perPage),
            count($filtered),
            $perPage,
            $currentPage,
            [
                'path' => $request->url(),
                'query' => $request->query(),
            ]
        );

        return view('pages.news.index', [
            'newsList' => $news,
            'search' => $search,
        ]);
    }

    public function show(string $slug): View
    {
        $article = collect(PortalDummyData::news())->first(
            fn (array $item) => $item['slug'] === $slug && $item['status'] === 'published'
        );

        abort_if(! $article, 404);

        $latest = collect(PortalDummyData::news())
            ->filter(fn (array $item) => $item['slug'] !== $slug && $item['status'] === 'published')
            ->take(3)
            ->values()
            ->all();

        return view('pages.news.show', [
            'article' => $article,
            'latestNews' => $latest,
        ]);
    }
}
