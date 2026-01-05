<?php

namespace App\Http\Controllers;

use App\Models\Division;
use Illuminate\Http\Request;

class DivisionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = auth()->user();

        if ($user->isAuthor())
        {
            if (!$user->division_id) {
                abort(403, "Maaf anda tidak terdaftar.");
            }
            return redirect()->route('divisions.edit', $user->division_id);
        }

        $divisions = Division::all();

        return view('admin.divisions.index', compact('divisions'));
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
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Division $division)
    {
        $user = auth()->user();
        if ($user->isAuthor() && $user->division_id !== $division->id) {
            abort(403, 'You can only edit your own division.');
        }

        return view('admin.divisions.edit', compact('division'));
    
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Division $division)
    {
         $user = auth()->user();
        if ($user->isAuthor() && $user->division_id !== $division->id) {
            abort(403);
        }

        $request->validate([
            'logo' => 'nullable|image|max:2048',
            'description' => 'nullable|string|max:1000',
        ]);

        if ($request->hasFile('logo')) {
            if ($division->logo) {
                Storage::disk('public')->delete($division->logo);
            }
            $path = $request->file('logo')->store('divisions', 'public');
            $division->logo = $path;
        }

        $division->description = $request->description;
        $division->save();

        return back()->with('success', 'Division updated successfully.');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
