<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $events = $user->events()->orderBy('date', 'asc')->get();

        // Calculate aggregate statistics
        $totalEvents = $events->count();
        
        $totalBudget = 0;
        $totalSpent = 0;
        $totalGuests = 0;
        $rsvpAttending = 0;
        $rsvpPending = 0;

        foreach ($events as $event) {
            $totalBudget += $event->budget;
            
            // Calculate spent per event from budget items
            $totalSpent += $event->budgets()->sum('actual_cost');
            
            // Guest stats
            $totalGuests += $event->guests()->count();
            $rsvpAttending += $event->guests()->where('rsvp_status', 'attending')->count();
            $rsvpPending += $event->guests()->where('rsvp_status', 'pending')->count();
        }

        return view('dashboard', compact(
            'events',
            'totalEvents',
            'totalBudget',
            'totalSpent',
            'totalGuests',
            'rsvpAttending',
            'rsvpPending'
        ));
    }
}
