<?php

namespace App\Http\Controllers;

use App\Models\NoDue;
use Illuminate\Http\Request;

class NoDueController extends Controller
{
    public function index(Request $request)
    {
        // Validate URL filters too, so unsupported status values are never queried.
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', 'in:Pending,Cleared,Rejected'],
        ]);

        $query = NoDue::query();

        if (!empty($filters['search'])) {
            $term = trim($filters['search']);
            $query->where(function ($q) use ($term) {
                $q->where('student_name', 'like', "%{$term}%")
                  ->orWhere('enrollment_no', 'like', "%{$term}%")
                  ->orWhere('department', 'like', "%{$term}%");
            });
        }

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        $noDues = $query->latest()->paginate(10)->withQueryString();
        $stats = [
            'total' => NoDue::count(),
            'pending' => NoDue::where('status', 'Pending')->count(),
            'cleared' => NoDue::where('status', 'Cleared')->count(),
            'rejected' => NoDue::where('status', 'Rejected')->count(),
            'pending_amount' => NoDue::where('status', 'Pending')->sum('amount'),
        ];
        return view('no-dues.index', compact('noDues', 'stats'));
    }

    public function create()
    {
        return view('no-dues.create', ['noDue' => new NoDue()]);
    }

    public function store(Request $request)
    {
        NoDue::create($this->validatedData($request));
        return redirect()->route('no-dues.index')->with('success', 'No-dues record created successfully.');
    }

    public function show(NoDue $noDue)
    {
        return view('no-dues.show', compact('noDue'));
    }

    public function edit(NoDue $noDue)
    {
        return view('no-dues.edit', compact('noDue'));
    }

    public function update(Request $request, NoDue $noDue)
    {
        $noDue->update($this->validatedData($request));
        return redirect()->route('no-dues.index')->with('success', 'No-dues record updated successfully.');
    }

    public function destroy(NoDue $noDue)
    {
        $noDue->delete();
        return redirect()->route('no-dues.index')->with('success', 'No-dues record deleted successfully.');
    }

    private function validatedData(Request $request): array
    {
        return $request->validate([
            'student_name' => ['required', 'string', 'max:150'],
            'enrollment_no' => ['required', 'string', 'max:50'],
            'department' => ['required', 'string', 'max:100'],
            'semester' => ['required', 'integer', 'between:1,12'],
            'email' => ['nullable', 'email', 'max:150'],
            'dues_type' => ['required', 'in:Library,Laboratory,Fees,Sports,Hostel,Other'],
            'amount' => ['required', 'numeric', 'min:0', 'max:9999999'],
            'status' => ['required', 'in:Pending,Cleared,Rejected'],
            'remarks' => ['nullable', 'string', 'max:1000'],
        ]);
    }
}
