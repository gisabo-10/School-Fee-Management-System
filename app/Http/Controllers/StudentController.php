<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $query = Student::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('registration_number', 'like', "%{$search}%")
                  ->orWhere('parent_phone', 'like', "%{$search}%");
            });
        }

        if ($request->filled('class')) {
            $query->byClass($request->class);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $students = $query->with('payments')->latest()->paginate(15);
        $classes = ['S1', 'S2', 'S3', 'S4', 'S5', 'S6'];
        $stats = [
            'total' => Student::count(),
            'active' => Student::active()->count(),
            'male' => Student::where('gender', 'male')->count(),
            'female' => Student::where('gender', 'female')->count(),
        ];

        if ($request->ajax()) {
            return response()->json([
                'html' => view('students.partials.table', compact('students'))->render(),
                'pagination' => $students->links()->toHtml(),
            ]);
        }

        return view('students.index', compact('students', 'classes', 'stats'));
    }

    public function create()
    {
        $classes = ['S1', 'S2', 'S3', 'S4', 'S5', 'S6'];
        return view('students.create', compact('classes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'gender' => 'required|in:male,female',
            'class' => 'required|string',
            'parent_phone' => 'nullable|string|max:20',
            'parent_email' => 'nullable|email|max:255',
            'address' => 'nullable|string|max:500',
            'dob' => 'nullable|date',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'status' => 'required|in:active,graduated,suspended,withdrawn',
        ]);

        $validated['registration_number'] = 'STU' . date('Y') . str_pad(Student::max('id') + 1, 5, '0', STR_PAD_LEFT);

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('students/photos', 'public');
        }

        $student = Student::create($validated);

        ActivityLog::log('Created student: ' . $student->name, 'Student', "Created student {$student->name} (Reg: {$student->registration_number})");

        return redirect()->route('students.index')
            ->with('success', 'Student created successfully.');
    }

    public function show(Student $student)
    {
        $student->load(['payments.fee.category', 'payments.recorder', 'scholarships']);
        $classes = ['S1', 'S2', 'S3', 'S4', 'S5', 'S6'];
        return view('students.show', compact('student', 'classes'));
    }

    public function edit(Student $student)
    {
        $classes = ['S1', 'S2', 'S3', 'S4', 'S5', 'S6'];
        return view('students.edit', compact('student', 'classes'));
    }

    public function update(Request $request, Student $student)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'gender' => 'required|in:male,female',
            'class' => 'required|string',
            'parent_phone' => 'nullable|string|max:20',
            'parent_email' => 'nullable|email|max:255',
            'address' => 'nullable|string|max:500',
            'dob' => 'nullable|date',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'status' => 'required|in:active,graduated,suspended,withdrawn',
        ]);

        if ($request->hasFile('photo')) {
            if ($student->photo) {
                Storage::disk('public')->delete($student->photo);
            }
            $validated['photo'] = $request->file('photo')->store('students/photos', 'public');
        }

        $student->update($validated);

        ActivityLog::log('Updated student: ' . $student->name, 'Student', "Updated student {$student->name}");

        return redirect()->route('students.index')
            ->with('success', 'Student updated successfully.');
    }

    public function destroy(Student $student)
    {
        $name = $student->name;
        if ($student->photo) {
            Storage::disk('public')->delete($student->photo);
        }
        $student->delete();

        ActivityLog::log('Deleted student: ' . $name, 'Student', "Deleted student {$name}");

        return redirect()->route('students.index')
            ->with('success', 'Student deleted successfully.');
    }

    public function search(Request $request)
    {
        $query = $request->get('q');
        $students = Student::active()
            ->where(function($q) use ($query) {
                $q->where('name', 'like', "%{$query}%")
                  ->orWhere('registration_number', 'like', "%{$query}%")
                  ->orWhere('parent_phone', 'like', "%{$query}%");
            })
            ->limit(10)
            ->get(['id', 'name', 'registration_number', 'class', 'photo']);

        return response()->json($students);
    }
}
