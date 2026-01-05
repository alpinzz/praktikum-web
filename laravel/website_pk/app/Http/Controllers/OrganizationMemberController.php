<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateOrganizationMemberRequest;
use App\Models\Division;
use App\Models\OrganizationMember;
use Illuminate\Http\Request;


class OrganizationMemberController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = auth()->user();

        $query = OrganizationMember::with('division')->orderBy('division_id')->orderBy('order');

        if ($user->isAuthor()) {
            $query->where('division_id', $user->division_id);
        }

        $members = $query->paginate(10);

        return view('admin.organization.index', compact('members'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {

        // dd(auth()->user());
        // dd(auth()->user()->isAdmin());

        $user = auth()->user();

        $divisions = $user->isAdmin() ? Division::all() : Division::where('id', $user->division_id)->get();

        return view('admin.organization.create', compact('divisions'));
    }

    /**
     * Store a newly created resource in storage.
     */
        public function store(Request $request)
        {
            $data = $request->validate([
                'name' => 'required|string|max:255',
                'position' => 'required|string',
                'division_id' => 'required|exists:divisions,id',
                'image' => 'nullable|image|max:2048'
            ]);

            if ($request->hasFile('photo')) {
                $path = $request->file('photo')->store('organization-photos', 'public');
                $data['photo'] = $path;
            }

            OrganizationMember::create($data);

            return redirect()->route('organization-members.index')->with('success', 'Berhasil menambah struktur organisasi');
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
    public function edit(OrganizationMember $organizationMember)
    {
        if (auth()->user()->isAuthor() && auth()->user()->division_id !== $organizationMember->division_id) {
            abort(403);
        }

        $divions = auth()->user()->isAdmin() ? Division::all() : Division::where('id', auth()->user()->division_id)->get();

        return view('admin.organization.edit', compact('organizationMember', 'divions'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateOrganizationMemberRequest $request, OrganizationMember $organizationMember)
    {
        if (auth()->user()->isAuthor() && auth()->user()->division_id !== $organizationMember->division_id) {
            abort(403);
        }

        $data = $request->validated();

        if ($request->hasFile('photo')) {
            // Delete old photo
            if ($organizationMember->photo) {
                Storage::disk('public')->delete($organizationMember->photo);
            }
            $path = $request->file('photo')->store('organization-photos', 'public');
            $data['photo'] = $path;
        }

        $organizationMember->update($data);

        return redirect()->route('organization-members.index')->with('success', 'Member updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(OrganizationMember $organizationMember)
    {
         if (auth()->user()->isAuthor() && auth()->user()->division_id !== $organizationMember->division_id) {
            abort(403);
        }

        if ($organizationMember->photo) {
            Storage::disk('public')->delete($organizationMember->photo);
        }

        $organizationMember->delete();

        return redirect()->route('organization-members.index')->with('success', 'Member deleted.');
    }
}
