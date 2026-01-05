<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\News;
use Illuminate\Http\Request;

class PublicNewsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = News::with(['user', 'category'])->where('is_published', 'true')->latest();

        if ($request->has('search')) {
            $query->where('title', 'like', '%' . $request->search . '%')->orWhere('content', 'like', '%' . $request->search . '%');
        }

        if ($request->has('category')) {
            $query->whereHas('category', function ($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        $news = $query->paginate(9)->withQueryString();

        $categories = Category::withCount('news')->get();
        $recentNews = News::where('is_published', true)->latest()->take(5)->get();

        return view('pages.news.index', compact('news', 'categories', 'recentNews'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show($slug)
    {
        $newsItem = News::with(['user', 'category', 'division'])->where('slug', $slug)->where('is_published', true)->firstOrFail();

        $newsItem->increment('views');

        $categories = Category::withCount('news')->get();
        $recentNews = News::where('is_published', true)->where('id', '!=', $newsItem->id)->latest()->take(5)->get();

        return view('pages.news.show', compact('newsItem', 'categories', 'recentNews'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
