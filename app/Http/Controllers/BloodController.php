<?php

namespace App\Http\Controllers;

use App\Models\Blood;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\BloodExport;

class BloodController extends Controller
{
    // List all donations
    public function index()
    {
        $bloods = Blood::latest()->get();
        return view('blood.index', compact('bloods'));
    }

    // Show create form
    public function create()
    {
        return view('blood.create');
    }

    // Store new donation
    public function store(Request $request)
    {
        $request->validate([
            'donor' => 'required',
            'type' => 'required',
            'bags' => 'required|integer|min:1',
            'status' => 'required',
            'donated_at' => 'required|date'
        ]);
        Blood::create($request->all());
        return redirect()->route('blood.index')->with('success', 'Added!');
    }

    // Show edit form
    public function edit(Blood $blood)
    {
        return view('blood.edit', compact('blood'));
    }

    // Update
    public function update(Request $request, Blood $blood)
    {
        $request->validate([
            'donor' => 'required',
            'type' => 'required',
            'bags' => 'required|integer|min:1',
            'status' => 'required',
            'donated_at' => 'required|date'
        ]);
        $blood->update($request->all());
        return redirect()->route('blood.index')->with('success', 'Updated!');
    }

    // Delete
    public function destroy(Blood $blood)
    {
        $blood->delete();
        return redirect()->route('blood.index')->with('success', 'Deleted!');
    }

    // Report page
    public function report()
    {
        $totalRecords = Blood::count();
        $totalBags = Blood::sum('bags');
        $used = Blood::where('status', 'used')->sum('bags');
        $expired = Blood::where('status', 'expired')->sum('bags');
        $available = Blood::where('status', 'available')->sum('bags');

        $types = ['A+', 'A-', 'B+', 'B-', 'O+', 'O-', 'AB+', 'AB-'];
        $summary = [];
        foreach ($types as $t) {
            $summary[$t] = [
                'total' => Blood::where('type', $t)->sum('bags'),
                'avail' => Blood::where('type', $t)->where('status', 'available')->sum('bags'),
                'used' => Blood::where('type', $t)->where('status', 'used')->sum('bags'),
                'expired' => Blood::where('type', $t)->where('status', 'expired')->sum('bags'),
            ];
        }

        return view('blood.report', compact('totalRecords', 'totalBags', 'used', 'expired', 'available', 'summary'));
    }

    // PDF export
    public function pdf()
    {
        $data = [
            'totalRecords' => Blood::count(),
            'totalBags' => Blood::sum('bags'),
            'used' => Blood::where('status', 'used')->sum('bags'),
            'expired' => Blood::where('status', 'expired')->sum('bags'),
            'available' => Blood::where('status', 'available')->sum('bags'),
            'summary' => $this->getSummary(),
            'date' => now()
        ];
        $pdf = Pdf::loadView('blood.pdf', $data);
        return $pdf->download('report.pdf');
    }

    // Excel export
    public function excel()
    {
        return Excel::download(new BloodExport, 'blood.xlsx');
    }

    private function getSummary()
    {
        $types = ['A+', 'A-', 'B+', 'B-', 'O+', 'O-', 'AB+', 'AB-'];
        $sum = [];
        foreach ($types as $t) {
            $sum[$t] = [
                'total' => Blood::where('type', $t)->sum('bags'),
                'avail' => Blood::where('type', $t)->where('status', 'available')->sum('bags'),
                'used' => Blood::where('type', $t)->where('status', 'used')->sum('bags'),
                'expired' => Blood::where('type', $t)->where('status', 'expired')->sum('bags'),
            ];
        }
        return $sum;
    }
}