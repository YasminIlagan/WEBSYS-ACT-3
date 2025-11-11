<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Education;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class ResumeController extends Controller
{
    public function show($id)
    {
        $user = User::with('educations')->findOrFail($id);
        return view('public.resume', compact('user'));
    }

    public function edit()
    {
        $user = Auth::user()->load('educations');
        return view('dashboard.edit_resume', compact('user'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:50',
            'address' => 'nullable|string|max:255',
            'birthday' => 'nullable|date',
            'age' => 'nullable|integer|min:0|max:150',
            'skills' => 'nullable|string',
            'education_text' => 'nullable|string',
            'hobbies' => 'nullable|string',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'education_rows' => 'nullable|array',
            'education_rows.*.year_from' => 'nullable|string|max:50',
            'education_rows.*.year_to' => 'nullable|string|max:50',
            'education_rows.*.school' => 'nullable|string|max:255',
            'education_rows.*.place' => 'nullable|string|max:255',
        ]);

        DB::beginTransaction();
        try {
            // Photo upload
            if ($request->hasFile('photo')) {
                if ($user->photo) {
                    Storage::disk('public')->delete($user->photo);
                }
                $user->photo = $request->file('photo')->store('photos', 'public');
            }

            // Basic fields
            $user->name = $validated['name'];
            $user->phone = $validated['phone'] ?? null;
            $user->address = $validated['address'] ?? null;
            $user->birthday = $validated['birthday'] ?? null;
            $user->age = $validated['age'] ?? null;
            $user->skills = $validated['skills'] ?? null;
            $user->education_text = $validated['education_text'] ?? null;
            $user->hobbies = $validated['hobbies'] ?? null;
            $user->save();

            // Sync educations (delete and recreate)
            if (isset($validated['education_rows'])) {
                $user->educations()->delete();
                foreach ($validated['education_rows'] as $row) {
                    if (empty($row['year_from']) && empty($row['year_to']) && empty($row['school']) && empty($row['place'])) {
                        continue;
                    }
                    $user->educations()->create([
                        'year_from' => $row['year_from'] ?? null,
                        'year_to' => $row['year_to'] ?? null,
                        'school' => $row['school'] ?? null,
                        'place' => $row['place'] ?? null,
                    ]);
                }
            }

            DB::commit();
            return redirect()->route('resume.edit')->with('success', 'Resume updated successfully.');
        } catch (\Throwable $e) {
            DB::rollBack();
            return redirect()->back()->withErrors(['error' => 'Failed to update resume: ' . $e->getMessage()]);
        }
    }
}