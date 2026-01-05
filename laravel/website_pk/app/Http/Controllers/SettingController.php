<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function editHomeAbout()
    {
        $settings = [
            'home_about_title' => Setting::get('home_about_title'),
            'home_about_headline' => Setting::get('home_about_headline'),
            'home_about_content' => Setting::get('home_about_content'),
            'home_about_image_url' => Setting::get('home_about_image_url'),
        ];

        return view('admin.settings.home_about', compact('settings'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function updateHomeAbout(Request $request)
    {
        $request->validate([
            'home_about_title' => 'required|string|max:100',
            'home_about_headline' => 'required|string|max:100',
            'home_about_content' => 'required|string',
            'home_about_image_file' => 'image|nullable|max:2048'
        ]);

        $oldPath = Setting::get('home_about_image_file');
        $newPath = $oldPath;

        if ($oldPath && Storage::disk('public')->exists($oldPath)) {
            Storage::disk('public')->delete($oldPath);
        }

        $newPath = $request->file('home_about_image_file')->store('settings', 'public');

        Setting::set('home_about_title', $request->home_about_title);
        Setting::set('home_about_headline', $request->home_about_headline);
        Setting::set('home_about_content', $request->home_about_content);
        Setting::set('home_about_image_file', $newPath);

        return redirect()->back()->with('success', 'Pengaturan Bagian About berhasil diperbarui.');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function updateVisionMission(Request $request)
    {
        $request->validate([
            'vision_content' => 'required|string',
            'mission_items' => 'required|array|min:1',
            'mission_items.*' => 'required|string|max:255'
        ]);

        $cleanMissionItems = array_filter($request->mission_items);

        Setting::set('vision_content', $request->vision_content);
        Setting::set('missions_items', json_encode($cleanMissionItems));

        return redirect()->route('settings.vision-mission.edit')->with('success', 'Visi & Misi berhasil diperbarui');
    }

    /**
     * Display the specified resource.
     */
    public function editVisionMission()
    {

        $visionContent = Setting::get('vision_content', 'Masukkan teks visi default di sini.');
        $missionItemsJson = Setting::get('mission_items');
        
        $missionItems = json_decode($missionItemsJson ?? '[]', true);
        
        if (empty($missionItems) || !is_array($missionItems)) {
             $missionItems = ['']; 
        }

        $settings = [
            'vision_content' => $visionContent,
            'mission_items' => $missionItems, 
        ];
        
        return view('admin.settings.vision_mission', compact('settings'));
    
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit()
    {
        return view('admin.settings.edit');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        $request->validate([
            'organization_logo' => 'nullable|image|max:2048',
            'site_name' => 'require|string|max:255'
        ]);

        Setting::UpdateOrCreate(
            ['key' => 'site_name'],
            ['value' => $request->site_name]
        );

        if ($request->hasFile('organization_logo')) {
            $oldLogo = Setting::get('organization_logo');

            if ($oldLogo && Storage::disk('public')->exists($oldLogo)) {
                Storage::disk('public')->delete($oldLogo);
            }

            $path = $request->file('organization_logo')->store('settings', 'public');

            Setting::UpdateOrCreate(
                ['key' => 'organization_logo'],
                ['value' => $path]
            );

            return back()->with('success', 'Berhasil update pengaturan');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
