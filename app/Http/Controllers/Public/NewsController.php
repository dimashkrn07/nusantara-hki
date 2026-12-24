<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NewsController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $news = News::query()
            ->published()
            ->with('user')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($inner) use ($search) {
                    $inner->where('title', 'like', '%'.$search.'%')
                        ->orWhere('excerpt', 'like', '%'.$search.'%');
                });
            })
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(6)
            ->withQueryString()
            ->through(fn (News $article) => $article->toPublicArray());

        return view('pages.news.index', [
            'newsList' => $news,
            'search' => $search,
        ]);
    }

    public function show(string $slug): View
    {
        $article = News::query()
            ->published()
            ->with('user')
            ->where('slug', $slug)
            ->firstOrFail();

        $latest = News::query()
            ->published()
            ->with('user')
            ->where('id', '!=', $article->id)
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->take(3)
            ->get()
            ->map(fn (News $item) => $item->toPublicArray())
            ->all();

        return view('pages.news.show', [
            'article' => $article->toPublicArray(),
            'latestNews' => $latest,
        ]);
    }
}
