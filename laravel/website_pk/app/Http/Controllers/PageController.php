<?php

namespace App\Http\Controllers;

use App\Models\Division;
use App\Models\Gallery;
use App\Models\News;
use App\Models\Setting;
use App\Models\Slider;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PageController extends Controller
{

    // public function index(): View
    // {
    //     $sliders = Slider::latest()->get();
    //     $latestNews = News::with('user', 'category')->latest()->take(3)->get();
    //     $bphDivision = Division::with(['members' => function ($query) {
    //         $query->orderBy('order'); 
    //     }])->firstWhere('slug', 'bph');

    //     if ($bphDivision) {
    //         $bphMembers = $bphDivision->members;
    //     }
    //     $profileVideo = 'https://www.youtube.com/embed/lorem_ipsum_video_id'; 

    //     return view('home', compact('sliders', 'latestNews', 'bphMembers', 'profileVideo'));
        
    // }

    public function about()
    {
        $divisions = Division::whereNotNull('logo')->get();

        $visiMisi = [
            'vision_content' => Setting::get('vision_content'),
            'mission_items' => Setting::get('mission_items', '[]'),
        ];

        return view('pages.about', compact('divisions', 'visiMisi'));
    }

    public function structure()
    {
        $divisions = Division::with(['members' => function ($query) {
            $query->orderBy('order');
        }])->get();

        $bph = $divisions->firstWhere('slug', 'bph');
        if ($bph) {
            $divisions = $divisions->reject(function ($value) use ($bph) {
                return $value->id === $bph->id;
            })->prepend($bph);
        }

        return view('pages.structure', compact('divisions'));
    }

    public function gallery()
    {
        $photos = Gallery::latest()->paginate(16);

        return view('pages.gallery', compact('photos'));
    }

    public function contact()
    {
        return view('pages.contact');
    }
} 
