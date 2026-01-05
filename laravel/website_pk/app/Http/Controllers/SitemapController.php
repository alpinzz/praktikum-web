<?php

namespace App\Http\Controllers;

use App\Models\Division;
use App\Models\News;
use Illuminate\Http\Request;

class SitemapController extends Controller
{
    public function index()
    {
        $news = News::where('is_published', true)->latest()->get();
        $divisions = Division::all();

        return response()->view('sitemap', [
            'news' => $news,
            'division' => $divisions
        ])->header('Content-Type', 'text/xml');
    }
}
