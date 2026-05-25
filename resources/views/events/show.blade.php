@extends('layouts.app')

@section('title', $event->name . ' Workspace | AuraPlan')

@section('content')
<!-- Workspace Header & Breadcrumbs -->
<div class="event-workspace-header animate-slide-in">
    <a href="{{ route('dashboard') }}" class="back-breadcrumb" id="back-to-deck-id">
        <i class="fa-solid fa-arrow-left-long"></i> Back to Planner Control Deck
    </a>
    
    <div class="event-title-bar">
        <div>
            <h1>{{ $event->name }}</h1>
            <p style="font-size:15px; color: var(--color-text-secondary);">
                <i class="fa-solid fa-calendar-day" style="color: var(--color-gold);"></i> {{ $event->date->format('l, F d, Y') }} &nbsp;|&nbsp; 
                <i class="fa-solid fa-location-dot" style="color: var(--color-gold);"></i> {{ $event->location }}
            </p>
        </div>
        
        <div style="display:flex; gap: 12px;">
            <button class="btn-secondary" onclick="openModal('modal-edit-event')" id="btn-edit-event-settings-id">
                <i class="fa-solid fa-gear"></i> Event Settings
            </button>
            <a href="{{ route('vendors.index') }}" class="btn-primary" id="btn-book-vendors-workspace-id">
                <i class="fa-solid fa-store"></i> Recruit Vendors
            </a>
        </div>
    </div>
</div>

<!-- Navigation Tabs Frost Interface -->
<div class="workspace-tabs animate-slide-in">
    <button class="tab-btn active" data-tab="summary" id="tab-btn-summary-id">
        <i class="fa-solid fa-eye"></i> General Summary
    </button>
    <button class="tab-btn" data-tab="guests" id="tab-btn-guests-id">
        <i class="fa-solid fa-users"></i> Guests List (<span id="count-total-guests">{{ $guestCount }}</span>)
    </button>
    <button class="tab-btn" data-tab="budget" id="tab-btn-budget-id">
        <i class="fa-solid fa-wallet"></i> Budget Planner
    </button>
    <button class="tab-btn" data-tab="vendors" id="tab-btn-vendors-id">
        <i class="fa-solid fa-handshake"></i> Coordinated Vendors ({{ $coordinatedVendors->count() }})
    </button>
</div>

<!-- ====================================================
     TAB PANE: GENERAL SUMMARY
     ==================================================== -->
<div class="tab-pane active" id="tab-summary">
    <div class="summary-deck">
        
        <!-- Summary Stats Card -->
        <div class="glass-card event-details-card">
            <h3 class="card-title">Planning Specifications</h3>
            
            <div class="detail-item">
                <span class="detail-label">Event Category</span>
                <span class="detail-value badge badge-info">{{ $event->type }}</span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Target Budget Limit</span>
                <span class="detail-value" style="font-weight: 700; color: var(--color-gold); font-family: monospace;">₹{{ number_format($event->budget, 2) }}</span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Outlays Transacted</span>
                <span class="detail-value" id="spent-value-display-summary" style="font-weight: 700; font-family: monospace;">₹{{ number_format($totalActual, 2) }}</span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Pending Commits</span>
                <span class="detail-value" style="font-family: monospace;">₹{{ number_format($totalEstimated, 2) }}</span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Venue Coordinates</span>
                <span class="detail-value">{{ $event->location }}</span>
            </div>
        </div>

        <!-- Budget Progress Widget -->
        <div class="glass-card metrics-summary-box">
            <h3 class="card-title">Budget Allocation Health</h3>
            
            <div style="display:flex; justify-content:space-between; align-items: baseline; margin-bottom: 8px;">
                <span style="font-size:14px; color: var(--color-text-secondary);">Transacted Outlays</span>
                <div>
                    <strong id="spent-value-display" style="font-size: 26px; color: var(--color-text-primary); font-family: monospace;">₹{{ number_format($totalActual, 2) }}</strong>
                    <span style="font-size:14px; color: var(--color-text-muted);">/ ₹{{ number_format($event->budget, 2) }}</span>
                </div>
            </div>

            <!-- Progress Bar -->
            <div class="budget-progress-bar">
                <div class="budget-progress-fill {{ $totalActual > $event->budget ? 'over-budget' : '' }}" style="width: {{ $budgetPercentage }}%;"></div>
            </div>
            
            <div style="display:flex; justify-content:space-between; margin-top: 14px; font-size:13px;">
                <span>Available Reserve: <strong id="remaining-value-display" style="font-family: monospace; color: {{ $budgetRemaining >= 0 ? 'var(--color-success)' : 'var(--color-danger)' }}">₹{{ number_format($budgetRemaining, 2) }}</strong></span>
                <span style="color: var(--color-text-muted);">{{ $budgetPercentage }}% Expended</span>
            </div>
        </div>
    </div>

    <!-- Visualizations: RSVP Doughnut & Budget Doughnut -->
    <div class="visualization-panel">
        
        <!-- RSVP Status Allocation -->
        <div class="glass-card">
            <h3 class="card-title">RSVP Breakdown</h3>
            <div class="chart-container">
                <canvas id="rsvpChart"></canvas>
            </div>
            <div style="display:flex; justify-content:center; gap: 16px; margin-top: 16px; font-size: 13px;">
                <span><i class="fa-solid fa-circle" style="color: var(--color-success); font-size: 10px;"></i> Attending (<span id="count-attending">{{ $attendingCount }}</span>)</span>
                <span><i class="fa-solid fa-circle" style="color: var(--color-warning); font-size: 10px;"></i> Pending (<span id="count-pending">{{ $pendingCount }}</span>)</span>
                <span><i class="fa-solid fa-circle" style="color: var(--color-danger); font-size: 10px;"></i> Declined (<span id="count-declined">{{ $declinedCount }}</span>)</span>
            </div>
        </div>

        <!-- Budget Expenses Distribution -->
        <div class="glass-card">
            <h3 class="card-title">Expense Category Outlays</h3>
            <div class="chart-container">
                <canvas id="budgetChart"></canvas>
            </div>
        </div>

    </div>
</div>

<!-- ====================================================
     TAB PANE: GUESTS LIST
     ==================================================== -->
<div class="tab-pane" id="tab-guests">
    <div class="glass-card">
        
        <!-- Table Action Bar -->
        <div class="list-actions">
            <div class="search-wrapper">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="text" id="guest-search-input" class="form-input" placeholder="Search guests..." onkeyup="filterGuestsTable()">
            </div>
            
            <button class="btn-primary" onclick="openModal('modal-add-guest')" id="btn-trigger-add-guest-modal-id">
                <i class="fa-solid fa-plus"></i> Add Guest
            </button>
        </div>

        <!-- Guest list Responsive Table -->
        <div class="table-responsive">
            <table class="luxury-table" id="guests-table-id">
                <thead>
                    <tr>
                        <th>Guest Name</th>
                        <th>Contact Email</th>
                        <th>Phone</th>
                        <th>RSVP Status</th>
                        <th>Dietary Requirements</th>
                        <th style="text-align: right;">Action</th>
                    </tr>
                </thead>
                <tbody id="guests-table-body-id">
                    @forelse($guests as $guest)
                        <tr class="guest-row" data-name="{{ strtolower($guest->name) }}">
                            <td style="font-weight: 600;">{{ $guest->name }}</td>
                            <td class="text-secondary">{{ $guest->email ?: '—' }}</td>
                            <td class="text-secondary">{{ $guest->phone ?: '—' }}</td>
                            <td>
                                <!-- Interactive RSVP Dropdown Selector (AJAX triggered!) -->
                                <select class="rsvp-dropdown-trigger badge {{ $guest->rsvp_status === 'attending' ? 'badge-success' : ($guest->rsvp_status === 'declined' ? 'badge-danger' : 'badge-warning') }}" 
                                        data-guest-id="{{ $guest->id }}" 
                                        data-name="{{ $guest->name }}"
                                        data-csrf="{{ csrf_token() }}"
                                        style="border: none; font-weight: 700; cursor: pointer; padding: 4px 8px; width: 110px;">
                                    <option value="pending" {{ $guest->rsvp_status === 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="attending" {{ $guest->rsvp_status === 'attending' ? 'selected' : '' }}>Attending</option>
                                    <option value="declined" {{ $guest->rsvp_status === 'declined' ? 'selected' : '' }}>Declined</option>
                                </select>
                            </td>
                            <td class="text-secondary" style="max-width: 200px; text-overflow: ellipsis; overflow: hidden; white-space: nowrap;">
                                {{ $guest->dietary_requirements ?: 'None' }}
                            </td>
                            <td style="text-align: right;">
                                <button type="button" class="btn-logout" onclick="deleteGuest(this, {{ $guest->id }}, '{{ csrf_token() }}')" title="Remove Guest">
                                    <i class="fa-solid fa-trash-can"></i>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="no-data-alert" style="padding: 30px;">
                                No guests currently drafted on your guest list.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
    </div>
</div>

<!-- ====================================================
     TAB PANE: BUDGET PLANNER
     ==================================================== -->
<div class="tab-pane" id="tab-budget">
    <div class="glass-card">
        
        <div class="list-actions">
            <p style="font-size:14px; color:var(--color-text-secondary);">
                Adjust inline sliders to specify transacted expenses. Highlighted entries represent budget alerts.
            </p>
            
            <button class="btn-primary" onclick="openModal('modal-add-budget')" id="btn-trigger-add-budget-modal-id">
                <i class="fa-solid fa-plus"></i> Add Line Expense
            </button>
        </div>

        <div class="table-responsive">
            <table class="luxury-table">
                <thead>
                    <tr>
                        <th>Category</th>
                        <th>Target Estimates (₹)</th>
                        <th>Actual Transacted (₹)</th>
                        <th style="width: 250px;">Transacted cost gauge</th>
                        <th>Explanatory Notes</th>
                        <th style="text-align: right;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($event->budgets as $budget)
                        <tr class="budget-line-row {{ $budget->actual_cost > $budget->estimated_cost ? 'over-budget-warning' : '' }}">
                            <td style="font-weight: 600;">
                                <i class="fa-solid fa-circle" style="font-size: 8px; margin-right: 6px; color: {{ $budget->actual_cost > $budget->estimated_cost ? 'var(--color-danger)' : 'var(--color-gold)' }}"></i> 
                                {{ $budget->category }}
                            </td>
                            <td class="budget-number" style="color: var(--color-text-secondary);">₹{{ number_format($budget->estimated_cost, 2) }}</td>
                            <td class="budget-number" style="font-weight: 700;">
                                ₹{{ number_format($budget->actual_cost, 2) }}
                            </td>
                            <td>
                                <!-- Interactive slider to update actual cost on the fly! -->
                                <input type="range" class="budget-inline-update" 
                                       style="width: 100%; accent-color: var(--color-gold); cursor: ew-resize;"
                                       min="0" 
                                       max="{{ max($budget->estimated_cost * 1.5, 5000) }}" 
                                       step="50"
                                       value="{{ $budget->actual_cost }}" 
                                       data-budget-id="{{ $budget->id }}"
                                       data-category="{{ $budget->category }}"
                                       data-estimated="{{ $budget->estimated_cost }}"
                                       data-csrf="{{ csrf_token() }}">
                            </td>
                            <td class="text-secondary" style="max-width: 240px; font-size:13px; text-overflow:ellipsis; overflow:hidden; white-space:nowrap;">
                                {{ $budget->notes ?: '—' }}
                            </td>
                            <td style="text-align: right;">
                                <button type="button" class="btn-logout" onclick="deleteBudget(this, {{ $budget->id }}, '{{ csrf_token() }}')" title="Remove Expense">
                                    <i class="fa-solid fa-trash-can"></i>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="no-data-alert" style="padding: 30px;">
                                No expenses drafted. Associate a coordinated vendor or create manual outlays to track budgets.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
    </div>
</div>

<!-- ====================================================
     TAB PANE: COORDINATED VENDORS
     ==================================================== -->
<div class="tab-pane" id="tab-vendors">
    <div class="glass-card">
        
        <div class="list-actions">
            <p style="font-size:14px; color:var(--color-text-secondary);">
                Recruited vendor credentials and operational hiring stages associated with this event workspace.
            </p>
            <a href="{{ route('vendors.index') }}" class="btn-primary btn-sm" id="btn-recruit-more-vendors-id">
                <i class="fa-solid fa-magnifying-glass-plus"></i> Search Vendor Directory
            </a>
        </div>

        <div class="table-responsive">
            <table class="luxury-table">
                <thead>
                    <tr>
                        <th>Vendor Corporate Name</th>
                        <th>Category</th>
                        <th>Regional Office</th>
                        <th>Price Level</th>
                        <th>Agreed Price (₹)</th>
                        <th>Booking Status</th>
                        <th style="text-align: right;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($coordinatedVendors as $vendor)
                        <tr>
                            <td style="font-weight: 600;">
                                <div style="display:flex; flex-direction:column;">
                                    <span>{{ $vendor->name }}</span>
                                    <span style="font-size:11px; font-weight:normal; color:var(--color-text-muted);"><i class="fa-solid fa-envelope"></i> {{ $vendor->contact_email }}</span>
                                </div>
                            </td>
                            <td>
                                <span class="vendor-type-badge">{{ $vendor->type }}</span>
                            </td>
                            <td class="text-secondary">{{ $vendor->location }}</td>
                            <td style="color: var(--color-gold); font-weight: 700; letter-spacing: 1px;">{{ $vendor->price_level }}</td>
                            <td class="budget-number" style="font-weight: 700;">
                                ₹{{ number_format($vendor->pivot->contract_price ?? 0.00, 2) }}
                            </td>
                            <td>
                                <!-- Interactive Dropdown for Pivot status changes (AJAX supported!) -->
                                <select class="vendor-status-trigger vendor-status-select badge {{ $vendor->pivot->status === 'Paid' || $vendor->pivot->status === 'Booked' ? 'badge-success' : ($vendor->pivot->status === 'Proposal Received' ? 'badge-info' : 'badge-warning') }}"
                                        data-pivot-id="{{ $vendor->pivot->id }}"
                                        data-price="{{ $vendor->pivot->contract_price ?? 0.00 }}"
                                        data-csrf="{{ csrf_token() }}">
                                    <option value="Inquired" {{ $vendor->pivot->status === 'Inquired' ? 'selected' : '' }}>Inquired</option>
                                    <option value="Proposal Received" {{ $vendor->pivot->status === 'Proposal Received' ? 'selected' : '' }}>Proposal Received</option>
                                    <option value="Booked" {{ $vendor->pivot->status === 'Booked' ? 'selected' : '' }}>Booked</option>
                                    <option value="Paid" {{ $vendor->pivot->status === 'Paid' ? 'selected' : '' }}>Paid</option>
                                </select>
                            </td>
                            <td style="text-align: right;">
                                <button type="button" class="btn-logout" onclick="removeCoordinatedVendor(this, {{ $event->id }}, {{ $vendor->id }}, '{{ csrf_token() }}')" title="Dismiss Vendor">
                                    <i class="fa-solid fa-unlink"></i>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="no-data-alert" style="padding: 30px;">
                                No coordinated vendors recruited yet. Filter and book from the directory to coordinate venues, florists, and bands.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
    </div>
</div>

<!-- ====================================================
     MODALS SECTION
     ==================================================== -->

<!-- Modal: Add Guest -->
<div class="modal-overlay" id="modal-add-guest">
    <div class="glass-card modal-container">
        <div class="modal-header">
            <h3>Draft Guest Invitation</h3>
            <button class="modal-close" onclick="closeModal('modal-add-guest')">&times;</button>
        </div>
        
        <form id="add-guest-form">
            @csrf
            <input type="hidden" name="event_id" value="{{ $event->id }}">
            
            <div class="form-group">
                <label for="guest_name" class="form-label">Full Name</label>
                <input type="text" name="name" id="guest_name" class="form-input" placeholder="e.g. Juliet Montague" required>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="guest_email" class="form-label">Email Address</label>
                    <input type="email" name="email" id="guest_email" class="form-input" placeholder="e.g. juliet@verona.org">
                </div>
                <div class="form-group">
                    <label for="guest_phone" class="form-label">Contact Phone</label>
                    <input type="text" name="phone" id="guest_phone" class="form-input" placeholder="e.g. (555) 234-9988">
                </div>
            </div>

            <div class="form-group">
                <label for="guest_rsvp" class="form-label">Initial RSVP Status</label>
                <select name="rsvp_status" id="guest_rsvp" class="form-input" required>
                    <option value="pending" selected>Pending</option>
                    <option value="attending">Attending</option>
                    <option value="declined">Declined</option>
                </select>
            </div>

            <div class="form-group">
                <label for="guest_diet" class="form-label">Dietary / Allergen Notes</label>
                <input type="text" name="dietary_requirements" id="guest_diet" class="form-input" placeholder="e.g. Vegetarian, Nut Allergy">
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 12px; margin-top: 16px;">
                <button type="button" class="btn-secondary" onclick="closeModal('modal-add-guest')">Cancel</button>
                <button type="submit" class="btn-primary">
                    <i class="fa-solid fa-user-plus"></i> Draft Guest
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal: Add Expense -->
<div class="modal-overlay" id="modal-add-budget">
    <div class="glass-card modal-container">
        <div class="modal-header">
            <h3>Add Expense Line Item</h3>
            <button class="modal-close" onclick="closeModal('modal-add-budget')">&times;</button>
        </div>
        
        <form id="add-budget-form">
            @csrf
            <input type="hidden" name="event_id" value="{{ $event->id }}">
            
            <div class="form-row">
                <div class="form-group">
                    <label for="budget_cat" class="form-label">Cost Category</label>
                    <select name="category" id="budget_cat" class="form-input" required>
                        <option value="">Select Category</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat }}">{{ $cat }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label for="budget_est" class="form-label">Estimated Limit (₹)</label>
                    <input type="number" name="estimated_cost" id="budget_est" class="form-input" placeholder="e.g. 5000" min="0" required>
                </div>
            </div>

            <div class="form-group">
                <label for="budget_act" class="form-label">Actual Outlay Paid (₹)</label>
                <input type="number" name="actual_cost" id="budget_act" class="form-input" placeholder="e.g. 4500 (Optional, defaults to 0)" min="0">
            </div>

            <div class="form-group">
                <label for="budget_notes" class="form-label">Operational Notes</label>
                <input type="text" name="notes" id="budget_notes" class="form-input" placeholder="e.g. Venue down payment contract signed">
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 12px; margin-top: 16px;">
                <button type="button" class="btn-secondary" onclick="closeModal('modal-add-budget')">Cancel</button>
                <button type="submit" class="btn-primary">
                    <i class="fa-solid fa-circle-dollar-to-slot"></i> Add Expense
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal: Event Settings (Edit Event) -->
<div class="modal-overlay" id="modal-edit-event">
    <div class="glass-card modal-container">
        <div class="modal-header">
            <h3>Update Event Parameters</h3>
            <button class="modal-close" onclick="closeModal('modal-edit-event')">&times;</button>
        </div>
        
        <form action="{{ route('events.update', $event->id) }}" method="POST" id="edit-event-form-id">
            @csrf
            @method('PUT')
            
            <div class="form-group">
                <label for="edit_event_name" class="form-label">Event / Couple Name</label>
                <input type="text" name="name" id="edit_event_name" class="form-input" value="{{ $event->name }}" required>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="edit_event_type" class="form-label">Category</label>
                    <select name="type" id="edit_event_type" class="form-input" required>
                        <option value="Wedding" {{ $event->type === 'Wedding' ? 'selected' : '' }}>Wedding</option>
                        <option value="Anniversary" {{ $event->type === 'Anniversary' ? 'selected' : '' }}>Anniversary</option>
                        <option value="Birthday" {{ $event->type === 'Birthday' ? 'selected' : '' }}>Birthday</option>
                        <option value="Gala" {{ $event->type === 'Gala' ? 'selected' : '' }}>Gala</option>
                        <option value="Corporate" {{ $event->type === 'Corporate' ? 'selected' : '' }}>Corporate</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="edit_event_date" class="form-label">Date</label>
                    <input type="date" name="date" id="edit_event_date" class="form-input" value="{{ $event->date->format('Y-m-d') }}" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="edit_event_location" class="form-label">Location / City</label>
                    <input type="text" name="location" id="edit_event_location" class="form-input" value="{{ $event->location }}" required>
                </div>
                
                <div class="form-group">
                    <label for="edit_event_budget" class="form-label">Target Budget (₹)</label>
                    <input type="number" name="budget" id="edit_event_budget" class="form-input" value="{{ $event->budget }}" min="0" required>
                </div>
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 12px; margin-top: 16px;">
                <button type="button" class="btn-secondary" onclick="closeModal('modal-edit-event')">Cancel</button>
                <button type="submit" class="btn-primary">
                    <i class="fa-solid fa-save"></i> Save Settings
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Custom Page Script to seed initial Chart.js states -->
<script>
    document.addEventListener('DOMContentLoaded', () => {
        // Initial RSVP values
        initRsvpChart({{ $attendingCount }}, {{ $declinedCount }}, {{ $pendingCount }});

        // Parse initial categories and values for expenses doughnut
        const expenseCategories = [];
        const expenseValues = [];
        
        @foreach($event->budgets()->selectRaw('category, sum(actual_cost) as total')->groupBy('category')->get() as $item)
            expenseCategories.push("{{ $item->category }}");
            expenseValues.push({{ (float)$item->total }});
        @endforeach

        initBudgetChart(expenseCategories, expenseValues);
    });

    // Simple list search filter helper
    function filterGuestsTable() {
        const input = document.getElementById('guest-search-input');
        const filter = input.value.toLowerCase();
        const rows = document.querySelectorAll('.guest-row');

        rows.forEach(row => {
            const name = row.getAttribute('data-name');
            if (name.includes(filter)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    }
</script>
@endsection
