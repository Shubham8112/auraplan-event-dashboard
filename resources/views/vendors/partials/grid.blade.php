@if($vendors->isEmpty())
    <div class="glass-card no-data-alert" style="grid-column: span 2; padding: 48px;">
        <i class="fa-solid fa-store-slash" style="font-size: 40px; color: var(--color-gold); margin-bottom: 16px; display: block;"></i>
        <p>No vendors matched your filter parameters.</p>
        <p style="font-size: 13px; margin-top: 6px;">Try adjusting price levels, locations, or reset search constraints.</p>
    </div>
@else
    <div class="vendor-grid">
        @foreach($vendors as $vendor)
            <div class="glass-card vendor-card">
                
                <!-- Card Header -->
                <div>
                    <div class="vendor-header">
                        <div class="vendor-title">
                            <h3>{{ $vendor->name }}</h3>
                        </div>
                        <span class="vendor-type-badge">{{ $vendor->type }}</span>
                    </div>

                    <!-- Description -->
                    <p class="vendor-description" title="{{ $vendor->description }}">{{ $vendor->description }}</p>
                    
                    <!-- Meta List -->
                    <div class="vendor-details-list">
                        <p>
                            <i class="fa-solid fa-location-dot"></i> {{ $vendor->location }}
                        </p>
                        <p>
                            <i class="fa-solid fa-tags"></i> 
                            Starting from 
                            <strong style="color: var(--color-text-primary);">
                                ₹{{ number_format($vendor->min_price, 2) }}
                                {{ $vendor->type === 'Catering' ? '/ guest' : '' }}
                            </strong>
                        </p>
                        @if($vendor->contact_email)
                            <p>
                                <i class="fa-solid fa-envelope"></i> {{ $vendor->contact_email }}
                            </p>
                        @endif
                    </div>
                </div>

                <!-- Card Footer Booking controls -->
                <div>
                    <div class="vendor-footer" style="margin-bottom: 14px;">
                        <div class="vendor-price-rating">
                            <span class="vendor-stars">
                                <!-- Draw stars based on ratings -->
                                @for($i = 1; $i <= 5; $i++)
                                    @if($i <= floor($vendor->rating))
                                        <i class="fa-solid fa-star"></i>
                                    @elseif($i - 0.5 <= $vendor->rating)
                                        <i class="fa-solid fa-star-half-stroke"></i>
                                    @else
                                        <i class="fa-regular fa-star"></i>
                                    @endif
                                @endfor
                                <strong style="color: var(--color-text-primary); font-size:12px;">{{ $vendor->rating }}</strong>
                            </span>
                            <span style="font-size:12px; color: var(--color-text-muted);">Price Tier: <strong style="color: var(--color-gold);">{{ $vendor->price_level }}</strong></span>
                        </div>
                    </div>

                    <!-- Interactive Quick Book Form -->
                    <div class="quick-book-container" style="background: rgba(7, 10, 16, 0.4); border: 1px solid var(--color-border-glass); border-radius: 8px; padding: 12px; margin-top: 8px;">
                        @if($events->isNotEmpty())
                            <form action="{{ route('vendors.associate') }}" method="POST" id="book-form-{{ $vendor->id }}">
                                @csrf
                                <input type="hidden" name="vendor_id" value="{{ $vendor->id }}">
                                
                                <div style="display:flex; flex-direction:column; gap: 8px;">
                                    <div style="display:flex; gap: 6px;">
                                        <!-- Select Event Dropdown -->
                                        <select name="event_id" class="form-input btn-sm" style="flex:1.5; padding: 6px; font-size:12px;" required id="book-select-{{ $vendor->id }}">
                                            <option value="">Choose Event...</option>
                                            @foreach($events as $event)
                                                <option value="{{ $event->id }}">{{ $event->name }}</option>
                                            @endforeach
                                        </select>
                                        
                                        <!-- Agreed Price input -->
                                        <input type="number" name="contract_price" class="form-input btn-sm" style="flex:1; padding: 6px; font-size:12px;" 
                                               placeholder="Price (₹)" value="{{ round($vendor->min_price) }}" min="0" required id="book-price-{{ $vendor->id }}">
                                    </div>
                                    
                                    <button type="submit" class="btn-primary btn-sm" style="width: 100%;" id="book-btn-{{ $vendor->id }}">
                                        <i class="fa-solid fa-handshake"></i> Book Vendor
                                    </button>
                                </div>
                            </form>
                        @else
                            <p style="font-size: 11px; text-align: center; color: var(--color-text-muted);">
                                <i class="fa-solid fa-lock" style="color:var(--color-gold);"></i> 
                                Create an event workspace on your <a href="{{ route('dashboard') }}" style="font-weight:600;">Dashboard</a> to book this vendor.
                            </p>
                        @endif
                    </div>
                </div>

            </div>
        @endforeach
    </div>
@endif
