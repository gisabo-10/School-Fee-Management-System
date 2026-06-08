<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\Password;

class SettingsController extends Controller
{
    public function index()
    {
        $users = User::all();
        $settings = [
            'school_name' => setting('school_name', 'SMARTFEE PRO School'),
            'school_address' => setting('school_address', 'Huye District, Rwanda'),
            'school_phone' => setting('school_phone', '+250 788 000 000'),
            'school_email' => setting('school_email', 'info@smartfeepro.edu'),
            'academic_year' => setting('academic_year', '2025-2026'),
        ];
        return view('settings.index', compact('users', 'settings'));
    }

    public function users()
    {
        $users = User::latest()->paginate(20);
        return view('settings.users', compact('users'));
    }

    public function createUser()
    {
        $roles = ['admin', 'accountant', 'student_viewer'];
        return view('settings.create-user', compact('roles'));
    }

    public function storeUser(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => ['required', 'confirmed', Password::defaults()],
            'role' => 'required|in:admin,accountant,student_viewer',
            'phone' => 'nullable|string|max:20',
        ]);

        $validated['password'] = Hash::make($validated['password']);
        User::create($validated);

        ActivityLog::log('Created user: ' . $validated['name'], 'Settings');

        return redirect()->route('settings.users')
            ->with('success', 'User created successfully.');
    }

    public function editUser(User $user)
    {
        $roles = ['admin', 'accountant', 'student_viewer'];
        return view('settings.edit-user', compact('user', 'roles'));
    }

    public function updateUser(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'role' => 'required|in:admin,accountant,student_viewer',
            'phone' => 'nullable|string|max:20',
        ]);

        if ($request->filled('password')) {
            $request->validate(['password' => ['confirmed', Password::defaults()]]);
            $validated['password'] = Hash::make($request->password);
        }

        $user->update($validated);

        ActivityLog::log('Updated user: ' . $user->name, 'Settings');

        return redirect()->route('settings.users')
            ->with('success', 'User updated successfully.');
    }

    public function destroyUser(User $user)
    {
        if ($user->id === auth()->id()) {
            return redirect()->route('settings.users')
                ->with('error', 'You cannot delete your own account.');
        }

        $user->delete();

        ActivityLog::log('Deleted user: ' . $user->name, 'Settings');

        return redirect()->route('settings.users')
            ->with('success', 'User deleted successfully.');
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'school_name' => 'required|string|max:255',
            'school_address' => 'nullable|string|max:500',
            'school_phone' => 'nullable|string|max:20',
            'school_email' => 'nullable|email|max:255',
            'academic_year' => 'required|string|max:20',
            'school_logo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        foreach ($validated as $key => $value) {
            if ($key !== 'school_logo') {
                \App\Models\Setting::updateOrCreate(['key' => $key], ['value' => $value]);
            }
        }

        if ($request->hasFile('school_logo')) {
            $path = $request->file('school_logo')->store('school', 'public');
            \App\Models\Setting::updateOrCreate(['key' => 'school_logo'], ['value' => $path]);
        }

        ActivityLog::log('Updated school settings', 'Settings');

        return redirect()->route('settings.index')->with('success', 'School settings updated successfully.');
    }

    public function unlockUser(User $user)
    {
        $user->update([
            'login_attempts' => 0,
            'locked_until' => null,
        ]);

        ActivityLog::log('Unlocked user: ' . $user->name, 'Settings');

        return redirect()->route('settings.index')->with('success', 'User unlocked successfully.');
    }

    public function backup()
    {
        return view('settings.backup');
    }

    public function runBackup()
    {
        try {
            Artisan::call('backup:run', ['--only-db' => true]);
            ActivityLog::log('Database backup created', 'Settings');
            return redirect()->route('settings.backup')
                ->with('success', 'Database backup completed successfully.');
        } catch (\Exception $e) {
            return redirect()->route('settings.backup')
                ->with('error', 'Backup failed: ' . $e->getMessage());
        }
    }

    public function schoolProfile()
    {
        return view('settings.school-profile');
    }

    public function updateSchoolProfile(Request $request)
    {
        $validated = $request->validate([
            'school_name' => 'required|string|max:255',
            'school_address' => 'nullable|string|max:500',
            'school_phone' => 'nullable|string|max:20',
            'school_email' => 'nullable|email|max:255',
            'school_website' => 'nullable|string|max:255',
            'school_motto' => 'nullable|string|max:500',
            'school_logo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $settings = [];

        if ($request->hasFile('school_logo')) {
            $settings['school_logo'] = $request->file('school_logo')->store('school', 'public');
            if (setting('school_logo')) {
                Storage::disk('public')->delete(setting('school_logo'));
            }
        }

        foreach ($validated as $key => $value) {
            if ($key !== 'school_logo') {
                $existing = \App\Models\Setting::where('key', $key)->first();
                if ($existing) {
                    $existing->update(['value' => $value]);
                } else {
                    \App\Models\Setting::create(['key' => $key, 'value' => $value]);
                }
            }
        }

        ActivityLog::log('Updated school profile', 'Settings');

        return redirect()->route('settings.school-profile')
            ->with('success', 'School profile updated successfully.');
    }
}
