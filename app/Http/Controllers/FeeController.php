<?php

namespace App\Http\Controllers;

use App\Models\Fee;
use App\Models\FeeCategory;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class FeeController extends Controller
{
    public function index()
    {
        $fees = Fee::with('category')->latest()->paginate(15);
        $categories = FeeCategory::all();
        $classes = ['S1', 'S2', 'S3', 'S4', 'S5', 'S6'];
        $totalFees = Fee::where('is_active', true)->sum('amount');

        return view('fees.index', compact('fees', 'categories', 'classes', 'totalFees'));
    }

    public function create()
    {
        $categories = FeeCategory::all();
        $classes = ['S1', 'S2', 'S3', 'S4', 'S5', 'S6'];
        return view('fees.create', compact('categories', 'classes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'fee_category_id' => 'required|exists:fee_categories,id',
            'class' => 'required|string',
            'amount' => 'required|numeric|min:0',
            'academic_year' => 'required|string',
            'term' => 'nullable|string',
            'due_date' => 'nullable|date',
            'late_penalty' => 'nullable|numeric|min:0',
        ]);

        $validated['late_penalty'] = $validated['late_penalty'] ?? 0;
        $validated['is_active'] = $request->has('is_active');

        Fee::create($validated);

        ActivityLog::log('Created fee structure', 'Fee', "Created fee for {$validated['class']} - {$validated['academic_year']}");

        return redirect()->route('fees.index')
            ->with('success', 'Fee structure created successfully.');
    }

    public function edit(Fee $fee)
    {
        $categories = FeeCategory::all();
        $classes = ['S1', 'S2', 'S3', 'S4', 'S5', 'S6'];
        return view('fees.edit', compact('fee', 'categories', 'classes'));
    }

    public function update(Request $request, Fee $fee)
    {
        $validated = $request->validate([
            'fee_category_id' => 'required|exists:fee_categories,id',
            'class' => 'required|string',
            'amount' => 'required|numeric|min:0',
            'academic_year' => 'required|string',
            'term' => 'nullable|string',
            'due_date' => 'nullable|date',
            'late_penalty' => 'nullable|numeric|min:0',
        ]);

        $validated['late_penalty'] = $validated['late_penalty'] ?? 0;
        $validated['is_active'] = $request->has('is_active');

        $fee->update($validated);

        ActivityLog::log('Updated fee structure', 'Fee', "Updated fee for {$validated['class']}");

        return redirect()->route('fees.index')
            ->with('success', 'Fee structure updated successfully.');
    }

    public function destroy(Fee $fee)
    {
        $fee->delete();

        ActivityLog::log('Deleted fee structure', 'Fee', "Deleted fee for {$fee->class}");

        return redirect()->route('fees.index')
            ->with('success', 'Fee structure deleted successfully.');
    }

    public function byClass($class)
    {
        $fees = Fee::with('category')
            ->where('class', $class)
            ->where('is_active', true)
            ->get();

        return response()->json($fees);
    }
}
