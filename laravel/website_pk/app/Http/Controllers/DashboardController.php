<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\News;
use App\Models\OrganizationMember;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $user = auth()->user();
        $stats = [];

        if ($user->isAdmin()) {
            $stats = [
                'news' => News::count(),
                'users' => User::count(),
                'members' => OrganizationMember::count(),
                'message' => Message::where('is_read', false)->count()
            ];

            $recentNews = News::with('user', 'division')->latest()->take(5)->get();
            $recentMessages = Message::latest()->take(5)->get();

            return view('dashboard', compact('stats', 'recentNews', 'recentMessages'));
        }

        if ($user->isAuthor()) {
            $divisionId = $user->division_id;

            $stats = [
                'news' => News::where('division_id', $divisionId)->count(),
                'members' => OrganizationMember::where('division_id', $divisionId)->count()
            ];

            $recentNews = News::where('division_id', $divisionId)->latest()->take(5)->get();

            return view('dashboard', compact('stats', 'recentNews'));
        }

        return view('dashboard');
    }
}
