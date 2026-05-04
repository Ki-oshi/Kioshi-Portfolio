<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $settings = SiteSetting::first();
        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $settings = SiteSetting::first();

        $request->validate([
            'site_name' => 'required',
        ]);

        $settings->update($request->all());

        return redirect()->route('admin.settings.index')
            ->with('success', 'Settings updated successfully.');
    }
}
