<?php

namespace App\Http\Controllers;

use App\Models\FeeCategory;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class FeeCategoryController extends Controller
{
    public function index()
    {
        $categories = FeeCategory::withCount('fees')->get();
        return view('fees.categories', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:fee_categories',
            'description' => 'nullable|string|max:500',
        ]);

        FeeCategory::create($validated);

        ActivityLog::log('Created fee category: ' . $validated['name'], 'Fee');

        return redirect()->route('fee-categories.index')
            ->with('success', 'Fee category created successfully.');
    }

    public function update(Request $request, FeeCategory $feeCategory)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:fee_categories,name,' . $feeCategory->id,
            'description' => 'nullable|string|max:500',
        ]);

        $feeCategory->update($validated);

        ActivityLog::log('Updated fee category: ' . $validated['name'], 'Fee');

        return redirect()->route('fee-categories.index')
            ->with('success', 'Fee category updated successfully.');
    }

    public function destroy(FeeCategory $feeCategory)
    {
        if ($feeCategory->fees()->count() > 0) {
            return redirect()->route('fee-categories.index')
                ->with('error', 'Cannot delete category with associated fees.');
        }

        $feeCategory->delete();

        ActivityLog::log('Deleted fee category', 'Fee');

        return redirect()->route('fee-categories.index')
            ->with('success', 'Fee category deleted successfully.');
    }
}
