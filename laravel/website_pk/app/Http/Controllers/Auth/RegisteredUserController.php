<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Division;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules;
use Illuminate\View\View;
use Illuminate\Support\Str;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {

        $divisions = Division::all();

        $roles = [
            1 => 'Admin',
            2 => 'Author'
        ];

        return view('auth.register', compact('divisions', 'roles'));
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            // 'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'role_id' => ['required', 'integer', 'in:1,2'],
            'email' => [
                Rule::requiredIf(fn () => $request->role_id == 1),
                'nullable',
                'string',
                'email',
                Rule::unique(User::class)->where(fn ($query) => $query->whereNotNull('email')),
            ],
            
            'division_id' => [
                'nullable',
                Rule::requiredIf(fn () => $request->role_id == 2),
                'exists:divisions,id',
            ],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $data = $request->only('name', 'role_id', 'password');

        if ($request->role_id == 1) {
            $data['email'] = $request->email;
            $data['is_approved'] = true;
            $data['email_verified_at'] = null;
        } else {
            $data['email'] = 'author_' . time() . Str::random(5) . '@noemail.com';
            $data['division_id'] = $request->division_id;
            $data['is_approved'] = false;
            $data['email_verified_at'] = null;
        }

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'role_id' => $data['role_id'],
            'division_id' => $data['division_id'] ?? null,
            'is_approved' => $data['is_approved'],
            'email_verified_at' => $data['email_verified_at'] ?? null,
            'password' => Hash::make($data['password']),
        ]);

        Auth::login($user);

        if ($request->role_id == 1) {
            event(new Registered($user));
            $message = 'Silahkan verifikasi email anda';
            return redirect()->route('verification.notice');
        } else {
            Auth::logout();
            $message = 'Akun berhasil didaftarkan, Tunggu persetujuan Admin.';
            return redirect()->route('login')->with('success', $message);
        }



    }
}
