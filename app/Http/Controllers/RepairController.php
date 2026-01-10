<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Repair;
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
        return view('repairs.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'complaint' => 'required|string',
            'complaint_date_time' => 'required|date',
            'specs' => 'nullable|string',
            'delivery_method' => 'required|in:pickup,ship',
            'photo' => 'nullable|image|max:2048',
        ]);

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('repair-photos', 'public');
        }

        Repair::create([
            'user_id' => auth()->id(),
            'complaint' => $validated['complaint'],
            'complaint_date_time' => $validated['complaint_date_time'],
            'specs' => $validated['specs'] ?? null,
            'delivery_method' => $validated['delivery_method'],
            'photo_path' => $photoPath,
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
            'received_by' => hash('sha256', auth()->id() . config('app.key')), // Encrypted admin ID who received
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
            'office_concern' => 'nullable|string|max:255',
            'photo' => 'nullable|image|max:2048',
            'shipping_receipt' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120', // 5MB max for receipts
        ]);

        // Automatically set received_by when admin accepts the repair (status changes to in_progress)
        if ($validated['diagnosis_status'] === 'in_progress' && !$repair->received_by) {
            $validated['received_by'] = hash('sha256', auth()->id() . config('app.key'));
        }

        // Automatically set date_release when status changes to completed (if not already set)
        if ($validated['diagnosis_status'] === 'completed' && !$repair->date_release) {
            $validated['date_release'] = now()->toDateString();
        }

        if ($request->hasFile('photo')) {
            // Delete old photo if exists
            if ($repair->photo_path) {
                Storage::disk('public')->delete($repair->photo_path);
            }
            $validated['photo_path'] = $request->file('photo')->store('repair-photos', 'public');
        }

        // Handle shipping receipt upload (only if delivery_method is 'ship')
        if ($request->hasFile('shipping_receipt') && $repair->delivery_method === 'ship') {
            // Delete old receipt if exists
            // Access the attribute to get the decrypted path for file deletion
            $oldReceiptPath = $repair->getRawOriginal('shipping_receipt_path');
            if ($oldReceiptPath) {
                try {
                    // Decrypt the old path to delete the file
                    $decryptedPath = Crypt::decryptString($oldReceiptPath);
                    if ($decryptedPath && Storage::disk('public')->exists($decryptedPath)) {
                        Storage::disk('public')->delete($decryptedPath);
                    }
                } catch (\Exception $e) {
                    // If decryption fails, continue with new upload
                }
            }
            // Store receipt file - the path will be encrypted by the mutator when saved
            $receiptPath = $request->file('shipping_receipt')->store('shipping-receipts', 'public');
            $validated['shipping_receipt_path'] = $receiptPath; // Will be encrypted by mutator on update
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
}
