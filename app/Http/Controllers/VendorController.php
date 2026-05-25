<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Vendor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VendorController extends Controller
{
    public function index(Request $request)
    {
        $query = Vendor::query();

        // Search text
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Type filter
        if ($request->filled('type')) {
            $query->where('type', $request->input('type'));
        }

        // Location filter
        if ($request->filled('location')) {
            $query->where('location', $request->input('location'));
        }

        // Price Level filter
        if ($request->filled('price_level')) {
            $query->where('price_level', $request->input('price_level'));
        }

        $vendors = $query->orderBy('rating', 'desc')->get();

        // Get user events to allow easy "Add to Event" selection
        $events = Auth::user()->events()->orderBy('date')->get();

        // Predefined filter options
        $types = ['Venue', 'Catering', 'Photography', 'Florist', 'Music/DJ', 'Planners'];
        $locations = ['Downtown', 'Coastal', 'Garden', 'Wine Country', 'Mountain'];
        $priceLevels = ['$', '$$', '$$$', '$$$$'];

        // AJAX response for real-time filter updates
        if ($request->wantsJson() || $request->header('X-Requested-With') === 'XMLHttpRequest') {
            return response()->json([
                'success' => true,
                'html' => view('vendors.partials.grid', compact('vendors', 'events'))->render()
            ]);
        }

        return view('vendors.index', compact('vendors', 'events', 'types', 'locations', 'priceLevels'));
    }

    public function associate(Request $request)
    {
        $request->validate([
            'event_id' => 'required|exists:events,id',
            'vendor_id' => 'required|exists:vendors,id',
            'contract_price' => 'nullable|numeric|min:0',
        ]);

        $event = Event::findOrFail($request->event_id);
        if ($event->user_id !== Auth::id()) {
            abort(403, 'Unauthorized.');
        }

        // Check if already associated
        if ($event->vendors()->where('vendor_id', $request->vendor_id)->exists()) {
            return back()->with('error', 'This vendor is already added to this event.');
        }

        $event->vendors()->attach($request->vendor_id, [
            'status' => 'Inquired',
            'contract_price' => $request->contract_price ?? 0.00
        ]);

        // If booking a vendor, automatically add a line item in the budgets table!
        $vendor = Vendor::findOrFail($request->vendor_id);
        $event->budgets()->create([
            'category' => $this->mapVendorTypeToBudgetCategory($vendor->type),
            'estimated_cost' => $request->contract_price ?? $vendor->min_price,
            'actual_cost' => 0.00,
            'notes' => 'Coordinated vendor: ' . $vendor->name . ' (' . $vendor->type . ')'
        ]);

        return back()->with('success', $vendor->name . ' has been added to ' . $event->name . '. A corresponding budget draft item has been added.');
    }

    public function updatePivot(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:Inquired,Proposal Received,Booked,Paid',
            'contract_price' => 'required|numeric|min:0',
        ]);

        // Find the event vendor relationship
        $user = Auth::user();
        
        // We find the event and update the pivot record
        $event = $user->events()->whereHas('vendors', function($q) use ($id) {
            $q->where('event_vendor.id', $id);
        })->firstOrFail();

        // Update raw pivot table record
        \DB::table('event_vendor')
            ->where('id', $id)
            ->update([
                'status' => $request->status,
                'contract_price' => $request->contract_price,
                'updated_at' => now(),
            ]);

        // Automatically update any corresponding budget item actual cost if marked as Paid!
        if ($request->status === 'Paid') {
            // Find corresponding budget item and update actual cost
            $vendorId = \DB::table('event_vendor')->where('id', $id)->value('vendor_id');
            $vendor = Vendor::find($vendorId);
            if ($vendor) {
                $budgetItem = $event->budgets()
                    ->where('notes', 'like', "%Coordinated vendor: {$vendor->name}%")
                    ->first();
                if ($budgetItem) {
                    $budgetItem->update([
                        'actual_cost' => $request->contract_price
                    ]);
                }
            }
        }

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Vendor coordination status updated successfully.',
                'budget_percentage' => $event->budget > 0 ? min(round(($event->budgets()->sum('actual_cost') / $event->budget) * 100), 100) : 0,
                'total_actual' => $event->budgets()->sum('actual_cost')
            ]);
        }

        return back()->with('success', 'Coordination updated successfully.');
    }

    public function disassociate(Request $request, $eventId, $vendorId)
    {
        $event = Event::findOrFail($eventId);
        if ($event->user_id !== Auth::id()) {
            abort(403, 'Unauthorized.');
        }

        // Detach vendor
        $event->vendors()->detach($vendorId);

        // Optional: delete corresponding coordinated budget item
        $vendor = Vendor::find($vendorId);
        if ($vendor) {
            $event->budgets()
                ->where('notes', 'like', "%Coordinated vendor: {$vendor->name}%")
                ->delete();
        }

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Vendor removed from coordination.',
                'total_actual' => $event->budgets()->sum('actual_cost')
            ]);
        }

        return back()->with('success', 'Vendor removed from coordination.');
    }

    private function mapVendorTypeToBudgetCategory($type)
    {
        $mapping = [
            'Venue' => 'Venue',
            'Catering' => 'Catering',
            'Florist' => 'Florist',
            'Photography' => 'Photography',
            'Music/DJ' => 'Entertainment',
            'Planners' => 'Other'
        ];
        return $mapping[$type] ?? 'Other';
    }
}
