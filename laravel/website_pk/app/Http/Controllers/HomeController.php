<?php

namespace App\Http\Controllers;

use App\Models\News;
use App\Models\OrganizationMember;
use App\Models\Setting;
use App\Models\Slider;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function __invoke()
    {
        $sliders = Slider::where('is_active', true)->orderBy('order')->get(['image', 'title']);

        $latestNews = News::with(['category', 'user'])->where('is_published', 'true')->latest()->take(3)->get();

        $bphMembers = OrganizationMember::whereHas('division', function ($query) {
            $query->where('name', 'BPH');
        })->orderBy('order')->get();

        $profileVideo = Setting::get('profile_video_url', 'https://www.youtube.com');

        $settings = [
        // Memberikan nilai default jika data belum ada di database
        'about_title' => Setting::get('home_about_title', 'Who We Are'),
        'about_headline' => Setting::get('home_about_headline', 'Moving Forward with Integrity & Purpose'),
        'about_content' => Setting::get('home_about_content', 'Kami adalah organisasi yang berdedikasi untuk mendorong kepemimpinan, layanan masyarakat, dan keunggulan struktural. Visi kami adalah memberdayakan individu untuk menciptakan dampak yang berarti.'),
        'about_image' => Setting::get('home_about_image_file', null),
    ]; 

        return view('home', compact('sliders', 'latestNews', 'bphMembers', 'profileVideo', 'settings'));
    }
}
