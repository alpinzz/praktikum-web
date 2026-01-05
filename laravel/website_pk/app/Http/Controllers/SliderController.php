<?php

namespace App\Http\Controllers;

use App\Models\Slider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SliderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $sliders = Slider::orderBy('order')->paginate(4);
        return view('admin.sliders.index', compact('sliders'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.sliders.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
            'title' => 'nullable|string|max:255',
            'order' => 'integer|min:0'
        ]);

        $path = $request->file('image')->store('sliders', 'public');

        Slider::create([
            'image' => '/storage/' . $path,
            'title' => $request->title,
            'order' => $request->order ?? 0,
            'is_active' => true,
        ]);

        return redirect()->route('sliders.index')->with('success', 'Slider berhasil dibuat');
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
    public function edit(Slider $slider)
    {
        return view('admin.sliders.edit', compact('slider'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Slider $slider)
    {
        $request->validate([
            'image' => 'required|image|mimes|jpeg,png,jpg,webp|max:2048',
            'title' => 'nullable|string|max:255',
            'order' => 'integer|min:0',
            'is_active' => 'boolean'
        ]);

        $data = $request->only([
            'title',
            'order',
            'is_active'
        ]);

        if ($request->hasFile('image')) {
            $oldPath = str_replace('/storage/', '', $slider->image);

            if (Storage::disk('public')->exists($oldPath)) {
                Storage::disk('public')->delete($oldPath);
            }

            $path = $request->file('image')->store('sliders', 'public');
            $data['image'] = '/storage/' . $path;
        }

        $slider->update($data);

        return redirect()->route('slider.index')->with('success', 'Slider berhasil diupdate');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Slider $slider)
    {
        $path = str_replace('/storage/', '', $slider->image);

        if (Storage::disk('public')->exists($path)) {
                Storage::disk('public')->delete($path);
            }

        $slider->delete();

        return redirect()->route('slider.index')->with('success', 'Slider berhasil dihapus');

    }
}
