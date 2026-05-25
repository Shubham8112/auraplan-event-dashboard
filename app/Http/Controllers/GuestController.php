<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Guest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GuestController extends Controller
{
    private function verifyEventOwner(Event $event)
    {
        if ($event->user_id !== Auth::id()) {
            abort(403, 'Unauthorized.');
        }
    }

    private function getGuestMetrics(Event $event)
    {
        $guests = $event->guests;
        return [
            'total' => $guests->count(),
            'attending' => $guests->where('rsvp_status', 'attending')->count(),
            'declined' => $guests->where('rsvp_status', 'declined')->count(),
            'pending' => $guests->where('rsvp_status', 'pending')->count(),
        ];
    }

    public function store(Request $request)
    {
        $request->validate([
            'event_id' => 'required|exists:events,id',
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:50',
            'rsvp_status' => 'required|in:pending,attending,declined',
            'dietary_requirements' => 'nullable|string|max:500',
        ]);

        $event = Event::findOrFail($request->event_id);
        $this->verifyEventOwner($event);

        $guest = Guest::create($request->all());

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Guest added successfully.',
                'guest' => $guest,
                'metrics' => $this->getGuestMetrics($event)
            ]);
        }

        return back()->with('success', 'Guest added successfully.');
    }

    public function update(Request $request, $id)
    {
        $guest = Guest::findOrFail($id);
        $event = $guest->event;
        $this->verifyEventOwner($event);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:50',
            'rsvp_status' => 'required|in:pending,attending,declined',
            'dietary_requirements' => 'nullable|string|max:500',
        ]);

        $guest->update($request->all());

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Guest updated successfully.',
                'guest' => $guest,
                'metrics' => $this->getGuestMetrics($event)
            ]);
        }

        return back()->with('success', 'Guest updated successfully.');
    }

    public function destroy(Request $request, $id)
    {
        $guest = Guest::findOrFail($id);
        $event = $guest->event;
        $this->verifyEventOwner($event);

        $guest->delete();

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Guest deleted successfully.',
                'metrics' => $this->getGuestMetrics($event)
            ]);
        }

        return back()->with('success', 'Guest deleted successfully.');
    }
}
