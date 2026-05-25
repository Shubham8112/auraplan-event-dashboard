@extends('layouts.app')

@section('title', 'Vendors Catalog | AuraPlan Luxury Event Organizer')

@section('content')
<!-- Header Area -->
<div class="welcome-header animate-slide-in" style="margin-bottom: 24px;">
    <div class="welcome-title">
        <h1>Bespoke <span>Vendors Directory</span></h1>
        <p>Browse and coordinate high-end venues, catering, florists, and entertainment agencies.</p>
    </div>
</div>

<div class="vendor-workspace animate-slide-in">
    
    <!-- Sidebar Filters Frosted Interface -->
    <aside class="glass-card filter-sidebar" style="padding: 20px;">
        <h3 class="card-title" style="font-size: 16px; margin-bottom: 16px; padding-bottom: 8px;">
            Filter Catalog
            <span id="btn-reset-filters" style="cursor:pointer; color: var(--color-gold); font-size:12px; font-weight:700;"><i class="fa-solid fa-rotate-left"></i> Reset</span>
        </h3>
        
        <form id="vendor-filter-form" onsubmit="return false;">
            <!-- Search Text -->
            <div class="filter-group">
                <label for="filter_search" class="form-label">Search Vendor</label>
                <div class="search-wrapper" style="max-width: 100%;">
                    <i class="fa-solid fa-magnifying-glass" style="left:12px;"></i>
                    <input type="text" name="search" id="filter_search" class="form-input" style="padding-left:36px;" placeholder="e.g. Ritz, Azure...">
                </div>
            </div>

            <!-- Type Selector -->
            <div class="filter-group">
                <label for="filter_type" class="form-label">Service Type</label>
                <select name="type" id="filter_type" class="form-input">
                    <option value="">All Services</option>
                    @foreach($types as $type)
                        <option value="{{ $type }}">{{ $type }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Location Selector -->
            <div class="filter-group">
                <label for="filter_location" class="form-label">Regional Location</label>
                <select name="location" id="filter_location" class="form-input">
                    <option value="">All Locations</option>
                    @foreach($locations as $loc)
                        <option value="{{ $loc }}">{{ $loc }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Price Tier Selector -->
            <div class="filter-group" style="border-bottom:none;">
                <label class="form-label">Price Level</label>
                <div class="price-selectors">
                    @foreach($priceLevels as $pl)
                        <button type="button" class="price-selector-btn" data-price="{{ $pl }}">{{ $pl }}</button>
                    @endforeach
                </div>
            </div>
        </form>
    </aside>

    <!-- Grid Results Area -->
    <section>
        <div id="vendor-grid-container" style="transition: opacity 0.2s ease;">
            <!-- Render Initial Vendor Grid Partial -->
            @include('vendors.partials.grid')
        </div>
    </section>

</div>
@endsection
