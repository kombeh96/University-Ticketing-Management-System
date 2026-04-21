<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    public function index()
    {
        $settings = [
            'app_name' => config('app.name'),
            'app_url' => config('app.url'),
            'mail_driver' => config('mail.default'),
            'timezone' => config('app.timezone'),
        ];

        return view('superadmin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'app_name' => 'required|string|max:255',
            'app_url' => 'required|url',
            'mail_driver' => 'required|string|in:smtp,mailgun,ses',
            'timezone' => 'required|string|timezone',
        ]);

        // In a real application, you would update config files or database
        // For demo purposes, we'll just return success

        return redirect()->route('superadmin.settings.index')
            ->with('success', 'Settings updated successfully!');
    }
}
