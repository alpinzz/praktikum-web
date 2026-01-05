<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function pendingApproval()
    {
        $pendingUsers = User::where('role_id', '2')->where('is_approved', false)->with('division')->latest()->paginate(15);

        return view('admin.users.pending', compact('pendingUsers'));
    }

    public function approve(User $user)
    {
        if ($user->role_id != 2 || $user->is_approved) {
            return back()->with('error', 'Pengguna tidak valid atau sudah disetujui');
        }

        $user->is_approved = true;
        $user->email_verified_at = now();
        $user->save();

        return back()->with('success', "Akun {$user->name} berhasil disetujui");
    }
}
