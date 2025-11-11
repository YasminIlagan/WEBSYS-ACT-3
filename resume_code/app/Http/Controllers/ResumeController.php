<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\User;

class ResumeController extends Controller
{
    public function dashboard()
    {
        // Get the authenticated user
        $user = User::findOrFail(session('user_id'));
        return view('private-resume', compact('user'));
    }

    public function edit()
    {
        // Get the authenticated user
        $user = User::findOrFail(session('user_id'));
        return view('edit-form', compact('user'));
    }

    public function update(Request $request)
    {
        // Get the authenticated user
        $user = User::findOrFail(session('user_id'));

        // Validate all fields
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:255',
            'birthday' => 'required|string|max:255',
            'age' => 'required|integer|min:1|max:120',
            'github' => 'required|url|max:255',
            'course' => 'required|string|max:255',
            'objective' => 'required|string',
            'skills' => 'required|string',
            'education' => 'required|string',
            'achievements' => 'required|string',
            'projects' => 'required|string',
            'certifications' => 'required|string',
            'hobbies' => 'required|string',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Handle photo upload
        if ($request->hasFile('photo')) {
            // Delete old photo if exists
            if ($user->photo && Storage::disk('public')->exists($user->photo)) {
                Storage::disk('public')->delete($user->photo);
            }

            // Store new photo
            $path = $request->file('photo')->store('photos', 'public');
            $validated['photo'] = $path;
        }

        // Update user data
        $user->update($validated);

        return redirect()->route('resume.edit')->with('success', 'Resume updated successfully!');
    }

    public function showPublic()
    {
        $user = User::firstOrFail();
        return view('public-resume', compact('user'));
    }
}
