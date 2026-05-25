@extends('layouts.app')

@section('title', 'Planner Control Deck | AuraPlan Luxury Event Organizer')

@section('content')
<!-- Dashboard Welcome Title -->
<div class="welcome-header animate-slide-in">
    <div class="welcome-title">
        <h1>Welcome Back, <span>{{ Auth::user()->name }}</span></h1>
        <p>Coordinate, budget, and design magnificent moments from your central command deck.</p>
    </div>
    <button class="btn-primary" onclick="openModal('modal-create-event')" id="btn-open-create-event-id">
        <i class="fa-solid fa-plus-circle"></i> Create New Event
    </button>
</div>

<!-- Dashboard High-Level Aggregates -->
<div class="dashboard-stats-grid">
    <div class="glass-card stat-card">
        <div class="stat-icon"><i class="fa-solid fa-calendar-days"></i></div>
        <div class="stat-info">
            <span class="stat-label">Active Events</span>
            <span class="stat-value">{{ $totalEvents }}</span>
        </div>
    </div>
    <div class="glass-card stat-card">
        <div class="stat-icon"><i class="fa-solid fa-wallet"></i></div>
        <div class="stat-info">
            <span class="stat-label">Total Budget Allocation</span>
            <span class="stat-value">₹{{ number_format($totalBudget, 2) }}</span>
        </div>
    </div>
    <div class="glass-card stat-card">
        <div class="stat-icon"><i class="fa-solid fa-credit-card"></i></div>
        <div class="stat-info">
            <span class="stat-label">Total Outlays (Spent)</span>
            <span class="stat-value">₹{{ number_format($totalSpent, 2) }}</span>
        </div>
    </div>
    <div class="glass-card stat-card">
        <div class="stat-icon"><i class="fa-solid fa-users"></i></div>
        <div class="stat-info">
            <span class="stat-label">Coordinated Guests</span>
            <span class="stat-value">{{ $totalGuests }}</span>
        </div>
    </div>
</div>

<!-- Dashboard Two-Column Layout -->
<div class="dashboard-sections">
    
    <!-- Primary Events Section -->
    <div class="glass-card">
        <h2 class="card-title">
            Your Event Portfolios 
            <span>Active planning workspaces</span>
        </h2>

        @if($events->isEmpty())
            <div class="no-data-alert">
                <i class="fa-solid fa-folder-open" style="font-size: 40px; color: var(--color-gold); margin-bottom: 16px; display: block;"></i>
                <p>No active event workspaces found.</p>
                <p style="font-size: 13px; margin-top: 6px; margin-bottom: 20px;">Click the button below to initiate a wedding, anniversary, or corporate gala.</p>
                <button class="btn-primary btn-sm" onclick="openModal('modal-create-event')" id="btn-alert-create-event-id">
                    <i class="fa-solid fa-circle-plus"></i> Initialize First Event
                </button>
            </div>
        @else
            <div class="event-deck">
                @foreach($events as $event)
                    <div class="event-card">
                        <div class="event-card-details">
                            <h3>{{ $event->name }}</h3>
                            <div class="event-meta">
                                <span>
                                    <i class="fa-solid fa-tag"></i> {{ $event->type }}
                                </span>
                                <span>
                                    <i class="fa-solid fa-calendar-day"></i> {{ $event->date->format('M d, Y') }}
                                </span>
                                <span>
                                    <i class="fa-solid fa-location-dot"></i> {{ $event->location }}
                                </span>
                                <span>
                                    <i class="fa-solid fa-sack-dollar"></i> ₹{{ number_format($event->budget, 0) }} Budget
                                </span>
                            </div>
                        </div>
                        
                        <div class="event-card-actions">
                            <a href="{{ route('events.show', $event->id) }}" class="btn-secondary btn-sm" id="btn-workspace-{{ $event->id }}">
                                <i class="fa-solid fa-sliders"></i> Enter Workspace
                            </a>
                            <form action="{{ route('events.destroy', $event->id) }}" method="POST" onsubmit="return confirm('Caution! Deleting this event will erase all corresponding budget records, guest lists, and vendor associations permanently.');" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-danger btn-sm" id="btn-delete-{{ $event->id }}" title="Delete Event">
                                    <i class="fa-solid fa-trash-can"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <!-- Sidebar Timeline / Quick Actions -->
    <div class="event-timeline-sidebar" style="display: flex; flex-direction: column; gap: 24px;">
        
        <!-- Quick Info Box -->
        <div class="glass-card">
            <h3 class="card-title">Next Steps</h3>
            <div class="timeline-quick-links" style="display: flex; flex-direction: column; gap: 14px;">
                <p style="font-size: 13px; line-height: 1.5;">
                    💡 <strong>Tip:</strong> Head over to the <strong>Vendors Catalog</strong> to search, filter, and coordinate premium venues, photographers, and caterers for your active events.
                </p>
                <a href="{{ route('vendors.index') }}" class="btn-primary btn-sm" style="width: 100%;" id="sidebar-vendors-link-id">
                    <i class="fa-solid fa-store"></i> Browse Vendors Catalog
                </a>
            </div>
        </div>
        
        <!-- RSVP Overview across events -->
        <div class="glass-card">
            <h3 class="card-title">RSVP Summaries</h3>
            @if($totalGuests > 0)
                <div class="rsvp-summary-breakdown" style="display: flex; flex-direction: column; gap: 12px; margin-top: 8px;">
                    <div style="display:flex; justify-content:space-between; font-size: 13px;">
                        <span><i class="fa-solid fa-circle-check" style="color: var(--color-success);"></i> Attending</span>
                        <strong style="color: var(--color-text-primary);">{{ $rsvpAttending }}</strong>
                    </div>
                    <div style="display:flex; justify-content:space-between; font-size: 13px;">
                        <span><i class="fa-solid fa-circle-minus" style="color: var(--color-warning);"></i> Pending</span>
                        <strong style="color: var(--color-text-primary);">{{ $rsvpPending }}</strong>
                    </div>
                    <div style="display:flex; justify-content:space-between; font-size: 13px;">
                        <span><i class="fa-solid fa-circle-xmark" style="color: var(--color-danger);"></i> Declined</span>
                        <strong style="color: var(--color-text-primary);">{{ $totalGuests - $rsvpAttending - $rsvpPending }}</strong>
                    </div>
                </div>
            @else
                <p style="font-size: 13px; font-style: italic; color: var(--color-text-muted);">No guests added across events yet.</p>
            @endif
        </div>
    </div>
</div>

<!-- Modal Dialog: Create Event -->
<div class="modal-overlay" id="modal-create-event">
    <div class="glass-card modal-container">
        <div class="modal-header">
            <h3>Initialize New Event Workspace</h3>
            <button class="modal-close" onclick="closeModal('modal-create-event')">&times;</button>
        </div>
        
        <form action="{{ route('events.store') }}" method="POST" id="create-event-form-id">
            @csrf
            
            <div class="form-group">
                <label for="event_name" class="form-label">Event / Couple Name</label>
                <input type="text" name="name" id="event_name" class="form-input" placeholder="e.g. Sophia & Liam's Wedding" required>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="event_type" class="form-label">Event Category</label>
                    <select name="type" id="event_type" class="form-input" required>
                        <option value="">Select Category</option>
                        <option value="Wedding">Wedding</option>
                        <option value="Anniversary">Anniversary</option>
                        <option value="Birthday">Birthday</option>
                        <option value="Gala">Gala</option>
                        <option value="Corporate">Corporate</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="event_date" class="form-label">Event Date</label>
                    <input type="date" name="date" id="event_date" class="form-input" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="event_location" class="form-label">Location / City</label>
                    <input type="text" name="location" id="event_location" class="form-input" placeholder="e.g. Napa Valley, CA" required>
                </div>
                
                <div class="form-group">
                    <label for="event_budget" class="form-label">Target Budget (₹)</label>
                    <input type="number" name="budget" id="event_budget" class="form-input" placeholder="e.g. 50000" min="0" required>
                </div>
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 12px; margin-top: 16px;">
                <button type="button" class="btn-secondary" onclick="closeModal('modal-create-event')" id="btn-cancel-create-event-id">Cancel</button>
                <button type="submit" class="btn-primary" id="btn-submit-create-event-id">
                    <i class="fa-solid fa-wand-magic-sparkles"></i> Launch Workspace
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
