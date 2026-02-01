<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Repair;
use App\Models\Unit;
use App\Models\SubUnit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Crypt;

class RepairController extends Controller
{
    // User methods
    public function index()
    {
        $repairs = auth()->user()->repairs()->latest()->get();
        return view('repairs.index', compact('repairs'));
    }

    public function create()
    {
        $units = Unit::all();
        $subUnits = SubUnit::all();
        return view('repairs.create', compact('units', 'subUnits'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'rank' => 'nullable|string|max:255',
            'department' => 'required|string|max:255',
            'repair_type' => 'required|in:cellphone,tablet,laptop,desktop_pc,printer,scanner,projector,monitor,keyboard,mouse,other',
            'complaint' => 'required|string',
            'complaint_date_time' => 'required|date',
        ]);

        // Update user profile if fields are provided
        auth()->user()->update([
            'first_name' => $validated['first_name'],
            'last_name' => $validated['last_name'],
            'rank' => $validated['rank'],
            'department' => $validated['department'],
        ]);

        // Get RPH unit (should be the only one)
        $rphUnit = Unit::where('name', 'RPH')->first();
        
        // Find sub_unit based on user's department
        $subUnit = SubUnit::where('acronym', $validated['department'])->first();

        Repair::create([
            'user_id' => auth()->id(),
            'unit_id' => $rphUnit?->id,
            'sub_unit_id' => $subUnit?->id,
            'complaint' => $validated['complaint'],
            'complaint_date_time' => $validated['complaint_date_time'],
            'repair_type' => $validated['repair_type'],
        ]);

        return redirect()->route('repairs.index')->with('success', 'Repair complaint submitted successfully!');
    }

    public function show(Repair $repair)
    {
        // Ensure user can only view their own repairs (unless admin)
        if ($repair->user_id !== auth()->id() && !auth()->user()->isAdmin()) {
            abort(403);
        }

        return view('repairs.show', compact('repair'));
    }

    // Admin methods
    public function adminIndex()
    {
        $repairs = Repair::with('user')->latest()->get();
        return view('admin.repairs.index', compact('repairs'));
    }

    public function adminShow(Repair $repair)
    {
        // Prevent admin from viewing/editing if repair is still pending
        if ($repair->diagnosis_status === 'pending') {
            abort(403, 'Cannot view or edit pending repairs. Please accept or decline the request first.');
        }
        
        $repair->load('user');
        return view('admin.repairs.show', compact('repair'));
    }

    public function accept(Repair $repair)
    {
        $repair->update([
            'diagnosis_status' => 'in_progress',
            'received_by' => auth()->user()->full_name, // Admin name who received
        ]);

        return redirect()->route('admin.repairs.index')->with('success', 'Repair request accepted successfully!');
    }

    public function decline(Repair $repair)
    {
        $repair->update([
            'diagnosis_status' => 'declined',
        ]);

        return redirect()->route('admin.repairs.index')->with('success', 'Repair request declined.');
    }

    public function adminUpdate(Request $request, Repair $repair)
    {
        // Prevent admin from updating pending repairs - must accept/decline first
        if ($repair->diagnosis_status === 'pending') {
            abort(403, 'Cannot update pending repairs. Please accept or decline the request first.');
        }

        $validated = $request->validate([
            'diagnosis' => 'nullable|string',
            'diagnosis_status' => 'required|in:declined,in_progress,completed',
            'recommendations' => 'nullable|string',
        ]);

        // Automatically set received_by when admin accepts the repair (status changes to in_progress)
        if ($validated['diagnosis_status'] === 'in_progress' && !$repair->received_by) {
            $validated['received_by'] = auth()->user()->full_name;
        }

        // Automatically set date_release when status changes to completed (if not already set)
        if ($validated['diagnosis_status'] === 'completed' && !$repair->date_release) {
            $validated['date_release'] = now()->toDateString();
        }

        $repair->update($validated);

        return redirect()->route('admin.repairs.show', $repair)->with('success', 'Repair updated successfully!');
    }

    public function done(Repair $repair)
    {
        // Prevent admin from marking done if repair is still pending
        if ($repair->diagnosis_status === 'pending') {
            abort(403, 'Cannot mark as done. Please accept or decline the request first.');
        }

        // Automatically set date_release to today and status to completed
        $repair->update([
            'diagnosis_status' => 'completed',
            'date_release' => now()->toDateString(),
        ]);

        return redirect()->route('admin.repairs.show', $repair)->with('success', 'Repair marked as done! Date release automatically set to today.');
    }

    public function updateItemsReceived(Request $request, Repair $repair)
    {
        // Ensure user can only update their own repairs
        if ($repair->user_id !== auth()->id()) {
            abort(403);
        }

        // Only allow update if repair is completed
        if ($repair->diagnosis_status !== 'completed') {
            abort(403, 'You can only update items received after the repair is completed.');
        }

        $validated = $request->validate([
            'items_received' => 'required|string',
        ]);

        $repair->update([
            'items_received' => $validated['items_received'],
        ]);

        return redirect()->route('repairs.show', $repair)->with('success', 'Items received updated successfully!');
    }

    /**
     * Print individual repair report with diagnosis and recommendations
     */
    public function print(Repair $repair)
    {
        $repair->load('user');
        return view('admin.repairs.print', compact('repair'));
    }

    /**
     * Print repair history (all completed repairs)
     */
    public function printHistory()
    {
        $repairs = Repair::with('user')
            ->where('diagnosis_status', 'completed')
            ->latest()
            ->get();
        
        return view('admin.repairs.print-history', compact('repairs'));
    }
}
