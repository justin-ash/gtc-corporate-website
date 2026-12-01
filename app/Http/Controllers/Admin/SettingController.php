<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $settings = Setting::all()->pluck('value', 'key')->toArray();
        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'app_name' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:100',
            'facebook' => 'nullable|string|max:255',
            'instagram' => 'nullable|string|max:255',
            'linkedin' => 'nullable|string|max:255',
            'twitter' => 'nullable|string|max:255',
            'working_hours' => 'nullable|string|max:255',
            'google_map_embeded' => 'nullable|string',
            'address' => 'nullable|string',
            'logo' => 'nullable|image|max:5120',
        ]);

        $keys = [
            'app_name',
            'email',
            'phone',
            'facebook',
            'instagram',
            'linkedin',
            'twitter',
            'working_hours',
            'google_map_embeded',
            'address',
        ];

        foreach ($keys as $key) {
            Setting::set($key, $request->input($key, ''));
        }

        // Handle logo file upload
        if ($request->hasFile('logo')) {
            $file = $request->file('logo');
            $filename = 'logo.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/settings'), $filename);
            Setting::set('logo', 'uploads/settings/' . $filename, 'file');
        }

        return redirect()->route('admin.settings.index')->with('success', 'GTC Global settings updated successfully!');
    }
}
