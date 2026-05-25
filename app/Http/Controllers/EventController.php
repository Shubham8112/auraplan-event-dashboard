<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EventController extends Controller
{
    public function index()
    {
        return redirect()->route('dashboard');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|string|max:100',
            'date' => 'required|date',
            'location' => 'required|string|max:255',
            'budget' => 'required|numeric|min:0',
        ]);

        $event = Auth::user()->events()->create([
            'name' => $request->name,
            'type' => $request->type,
            'date' => $request->date,
            'location' => $request->location,
            'budget' => $request->budget,
        ]);

        return redirect()->route('events.show', $event->id)->with('success', 'Event "' . $event->name . '" created successfully! Let\'s start building.');
    }

    public function show($id)
    {
        $event = Event::with(['guests', 'budgets', 'vendors'])->findOrFail($id);

        // Security check
        if ($event->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        // Budget Calculations
        $totalEstimated = $event->budgets()->sum('estimated_cost');
        $totalActual = $event->budgets()->sum('actual_cost');
        $budgetRemaining = $event->budget - $totalActual;
        $budgetPercentage = $event->budget > 0 ? min(round(($totalActual / $event->budget) * 100), 100) : 0;

        // Guest Calculations
        $guests = $event->guests;
        $guestCount = $guests->count();
        $attendingCount = $guests->where('rsvp_status', 'attending')->count();
        $declinedCount = $guests->where('rsvp_status', 'declined')->count();
        $pendingCount = $guests->where('rsvp_status', 'pending')->count();

        // Vendor Coordination
        $coordinatedVendors = $event->vendors;

        // Available categories for budget
        $categories = ['Venue', 'Catering', 'Florist', 'Photography', 'Entertainment', 'Attire', 'Other'];

        return view('events.show', compact(
            'event',
            'totalEstimated',
            'totalActual',
            'budgetRemaining',
            'budgetPercentage',
            'guests',
            'guestCount',
            'attendingCount',
            'declinedCount',
            'pendingCount',
            'coordinatedVendors',
            'categories'
        ));
    }

    public function update(Request $request, $id)
    {
        $event = Event::findOrFail($id);

        if ($event->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|string|max:100',
            'date' => 'required|date',
            'location' => 'required|string|max:255',
            'budget' => 'required|numeric|min:0',
        ]);

        $event->update([
            'name' => $request->name,
            'type' => $request->type,
            'date' => $request->date,
            'location' => $request->location,
            'budget' => $request->budget,
        ]);

        return redirect()->route('events.show', $event->id)->with('success', 'Event settings updated successfully.');
    }

    public function destroy($id)
    {
        $event = Event::findOrFail($id);

        if ($event->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        $eventName = $event->name;
        $event->delete();

        return redirect()->route('dashboard')->with('success', 'Event "' . $eventName . '" deleted successfully.');
    }
}
