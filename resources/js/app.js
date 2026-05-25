/**
 * AuraPlan - Luxury Interactive Client-side Script
 * Handcrafted Vanilla JS for seamless AJAX state management & Chart.js
 */

document.addEventListener('DOMContentLoaded', () => {
    // ----------------------------------------------------
    // Tab System (Event Show Page)
    // ----------------------------------------------------
    const tabButtons = document.querySelectorAll('.tab-btn');
    const tabPanes = document.querySelectorAll('.tab-pane');

    if (tabButtons.length > 0) {
        tabButtons.forEach(button => {
            button.addEventListener('click', () => {
                const targetTab = button.getAttribute('data-tab');

                // Remove active class from buttons & panes
                tabButtons.forEach(btn => btn.classList.remove('active'));
                tabPanes.forEach(pane => pane.classList.remove('active'));

                // Add active class to current button & panel
                button.classList.add('active');
                const targetPane = document.getElementById(`tab-${targetTab}`);
                if (targetPane) {
                    targetPane.classList.add('active');
                }
            });
        });
    }

    // ----------------------------------------------------
    // Modal System
    // ----------------------------------------------------
    window.openModal = function(modalId) {
        const modal = document.getElementById(modalId);
        if (modal) {
            modal.classList.add('active');
        }
    };

    window.closeModal = function(modalId) {
        const modal = document.getElementById(modalId);
        if (modal) {
            modal.classList.remove('active');
        }
    };

    // Close modal when clicking on overlay
    document.querySelectorAll('.modal-overlay').forEach(overlay => {
        overlay.addEventListener('click', (e) => {
            if (e.target === overlay) {
                overlay.classList.remove('active');
            }
        });
    });

    // ----------------------------------------------------
    // Chart.js Initializers
    // ----------------------------------------------------
    let rsvpChartInstance = null;
    let budgetChartInstance = null;

    window.initRsvpChart = function(attending, declined, pending) {
        const ctx = document.getElementById('rsvpChart');
        if (!ctx) return;

        if (rsvpChartInstance) {
            rsvpChartInstance.destroy();
        }

        // Check if there is any guest data
        const hasData = (attending + declined + pending) > 0;

        const data = hasData 
            ? [attending, declined, pending] 
            : [0, 0, 1]; // Fallback placeholder
        
        const colors = hasData 
            ? ['#10B981', '#F43F5E', '#F59E0B'] 
            : ['#1E293B'];

        const labels = hasData 
            ? ['Attending', 'Declined', 'Pending'] 
            : ['No Guests Added Yet'];

        rsvpChartInstance = new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: labels,
                datasets: [{
                    data: data,
                    backgroundColor: colors,
                    borderWidth: 1,
                    borderColor: 'rgba(255,255,255,0.05)'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            color: '#94A3B8',
                            font: { family: 'Outfit', size: 12 }
                        }
                    }
                },
                cutout: '65%'
            }
        });
    };

    window.initBudgetChart = function(categories, values) {
        const ctx = document.getElementById('budgetChart');
        if (!ctx) return;

        if (budgetChartInstance) {
            budgetChartInstance.destroy();
        }

        const hasData = values.length > 0 && values.reduce((a, b) => a + b, 0) > 0;

        const chartData = hasData ? values : [1];
        const chartLabels = hasData ? categories : ['No Expenses Recorded'];
        const chartColors = hasData 
            ? ['#D4AF37', '#8C7CF0', '#10B981', '#F59E0B', '#0EA5E9', '#EC4899', '#64748B'] 
            : ['#1E293B'];

        budgetChartInstance = new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: chartLabels,
                datasets: [{
                    data: chartData,
                    backgroundColor: chartColors,
                    borderWidth: 1,
                    borderColor: 'rgba(255,255,255,0.05)'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            color: '#94A3B8',
                            font: { family: 'Outfit', size: 12 }
                        }
                    }
                },
                cutout: '65%'
            }
        });
    };

    // ----------------------------------------------------
    // AJAX Guest List Manager
    // ----------------------------------------------------
    const addGuestForm = document.getElementById('add-guest-form');
    if (addGuestForm) {
        addGuestForm.addEventListener('submit', (e) => {
            e.preventDefault();
            const formData = new FormData(addGuestForm);
            
            fetch('/guests', {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': formData.get('_token')
                },
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    closeModal('modal-add-guest');
                    addGuestForm.reset();
                    showNotification('success', data.message);
                    
                    // Reload page or append table row dynamically
                    setTimeout(() => window.location.reload(), 800);
                } else {
                    showNotification('error', 'Failed to add guest. Check inputs.');
                }
            })
            .catch(err => {
                console.error(err);
                showNotification('error', 'A system error occurred.');
            });
        });
    }

    // Handle RSVP Select dropdown changes directly in the table!
    const rsvpSelects = document.querySelectorAll('.rsvp-dropdown-trigger');
    rsvpSelects.forEach(select => {
        select.addEventListener('change', () => {
            const guestId = select.getAttribute('data-guest-id');
            const newRsvp = select.value;
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') 
                || select.getAttribute('data-csrf');

            // Send AJAX update
            fetch(`/guests/${guestId}`, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({
                    rsvp_status: newRsvp,
                    name: select.getAttribute('data-name')
                })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    showNotification('success', `Guest status updated to ${newRsvp}.`);
                    
                    // Re-render RSVP Chart dynamically
                    const m = data.metrics;
                    initRsvpChart(m.attending, m.declined, m.pending);
                    
                    // Update counters in layout
                    const cntAttending = document.getElementById('count-attending');
                    const cntPending = document.getElementById('count-pending');
                    const cntDeclined = document.getElementById('count-declined');
                    if (cntAttending) cntAttending.innerText = m.attending;
                    if (cntPending) cntPending.innerText = m.pending;
                    if (cntDeclined) cntDeclined.innerText = m.declined;
                } else {
                    showNotification('error', 'Could not update RSVP.');
                }
            })
            .catch(err => {
                console.error(err);
                showNotification('error', 'Error updating guest RSVP.');
            });
        });
    });

    // AJAX Guest Delete
    window.deleteGuest = function(btn, guestId, csrfToken) {
        if (!confirm('Are you sure you want to remove this guest?')) return;

        fetch(`/guests/${guestId}`, {
            method: 'DELETE',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            }
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                showNotification('success', 'Guest removed.');
                const row = btn.closest('tr');
                row.style.transform = 'translateX(50px)';
                row.style.opacity = '0';
                setTimeout(() => {
                    row.remove();
                    // Re-render RSVP Chart dynamically
                    const m = data.metrics;
                    initRsvpChart(m.attending, m.declined, m.pending);
                    // Update counters in layout
                    const cntTotal = document.getElementById('count-total-guests');
                    if (cntTotal) cntTotal.innerText = m.total;
                }, 300);
            }
        })
        .catch(err => console.error(err));
    };

    // ----------------------------------------------------
    // AJAX Budget Manager
    // ----------------------------------------------------
    const addBudgetForm = document.getElementById('add-budget-form');
    if (addBudgetForm) {
        addBudgetForm.addEventListener('submit', (e) => {
            e.preventDefault();
            const formData = new FormData(addBudgetForm);

            fetch('/budgets', {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': formData.get('_token')
                },
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    closeModal('modal-add-budget');
                    addBudgetForm.reset();
                    showNotification('success', 'Budget item added successfully.');
                    setTimeout(() => window.location.reload(), 800);
                } else {
                    showNotification('error', 'Failed to add budget item.');
                }
            })
            .catch(err => console.error(err));
        });
    }

    // Handle Inline Cost sliders or input updates!
    const budgetInputs = document.querySelectorAll('.budget-inline-update');
    budgetInputs.forEach(input => {
        input.addEventListener('change', () => {
            const budgetId = input.getAttribute('data-budget-id');
            const category = input.getAttribute('data-category');
            const estimated = parseFloat(input.getAttribute('data-estimated'));
            const actualVal = parseFloat(input.value);
            const csrfToken = input.getAttribute('data-csrf');

            fetch(`/budgets/${budgetId}`, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({
                    category: category,
                    estimated_cost: estimated,
                    actual_cost: actualVal
                })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    showNotification('success', 'Budget actual cost updated.');
                    
                    // Recalculate metrics on the fly!
                    const m = data.metrics;
                    
                    // Update progress bar
                    const progressFill = document.querySelector('.budget-progress-fill');
                    if (progressFill) {
                        progressFill.style.width = `${m.percentage}%`;
                        if (m.total_actual > m.event_budget) {
                            progressFill.classList.add('over-budget');
                        } else {
                            progressFill.classList.remove('over-budget');
                        }
                    }

                    // Update label values
                    const valSpent = document.getElementById('spent-value-display');
                    const valRemaining = document.getElementById('remaining-value-display');
                    if (valSpent) valSpent.innerText = `₹${parseFloat(m.total_actual).toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2})}`;
                    if (valRemaining) valRemaining.innerText = `₹${parseFloat(m.remaining).toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2})}`;

                    // Update allocation chart
                    const categories = m.by_category.map(item => item.category);
                    const values = m.by_category.map(item => parseFloat(item.total_actual));
                    initBudgetChart(categories, values);
                }
            })
            .catch(err => console.error(err));
        });
    });

    // AJAX Budget Delete
    window.deleteBudget = function(btn, budgetId, csrfToken) {
        if (!confirm('Are you sure you want to delete this expense line?')) return;

        fetch(`/budgets/${budgetId}`, {
            method: 'DELETE',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            }
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                showNotification('success', 'Expense removed.');
                const row = btn.closest('tr');
                row.style.opacity = '0';
                setTimeout(() => {
                    row.remove();
                    // Recalculate metrics on the fly!
                    const m = data.metrics;
                    
                    // Update progress bar
                    const progressFill = document.querySelector('.budget-progress-fill');
                    if (progressFill) {
                        progressFill.style.width = `${m.percentage}%`;
                    }
                    // Update displays
                    const valSpent = document.getElementById('spent-value-display');
                    const valRemaining = document.getElementById('remaining-value-display');
                    if (valSpent) valSpent.innerText = `₹${parseFloat(m.total_actual).toLocaleString(undefined, {minimumFractionDigits: 2})}`;
                    if (valRemaining) valRemaining.innerText = `₹${parseFloat(m.remaining).toLocaleString(undefined, {minimumFractionDigits: 2})}`;
                    
                    // Update chart
                    const categories = m.by_category.map(item => item.category);
                    const values = m.by_category.map(item => parseFloat(item.total_actual));
                    initBudgetChart(categories, values);
                }, 300);
            }
        })
        .catch(err => console.error(err));
    };

    // ----------------------------------------------------
    // AJAX Vendor Coordination Dropdown
    // ----------------------------------------------------
    const vendorStatusSelects = document.querySelectorAll('.vendor-status-trigger');
    vendorStatusSelects.forEach(select => {
        select.addEventListener('change', () => {
            const pivotId = select.getAttribute('data-pivot-id');
            const newStatus = select.value;
            const price = parseFloat(select.getAttribute('data-price'));
            const csrfToken = select.getAttribute('data-csrf');

            fetch(`/vendors/coordination/${pivotId}`, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({
                    status: newStatus,
                    contract_price: price
                })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    showNotification('success', `Vendor coordination marked as ${newStatus}.`);
                    // If marked as paid, it might have updated budget actuals, reload displays
                    if (newStatus === 'Paid') {
                        setTimeout(() => window.location.reload(), 800);
                    }
                }
            })
            .catch(err => console.error(err));
        });
    });

    // AJAX Disassociate Vendor
    window.removeCoordinatedVendor = function(btn, eventId, vendorId, csrfToken) {
        if (!confirm('Are you sure you want to remove this vendor from this event? This will also remove their corresponding budget draft.')) return;

        fetch(`/vendors/coordination/${eventId}/${vendorId}`, {
            method: 'DELETE',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            }
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                showNotification('success', 'Vendor removed from event.');
                btn.closest('tr').remove();
                setTimeout(() => window.location.reload(), 500);
            }
        })
        .catch(err => console.error(err));
    };

    // ----------------------------------------------------
    // Dynamic Real-time Vendor Catalog Filter
    // ----------------------------------------------------
    const filterForm = document.getElementById('vendor-filter-form');
    const vendorGridContainer = document.getElementById('vendor-grid-container');

    if (filterForm && vendorGridContainer) {
        const inputs = filterForm.querySelectorAll('select, input[type="text"]');
        
        const triggerFilter = () => {
            const formData = new FormData(filterForm);
            const searchParams = new URLSearchParams();
            
            for (const [key, value] of formData.entries()) {
                if (value) {
                    searchParams.append(key, value);
                }
            }

            // Also keep price level if clicked active
            const activePriceBtn = filterForm.querySelector('.price-selector-btn.active');
            if (activePriceBtn) {
                searchParams.append('price_level', activePriceBtn.getAttribute('data-price'));
            }

            fetch(`/vendors?${searchParams.toString()}`, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    // Update grid container with subtle fade effect
                    vendorGridContainer.style.opacity = '0';
                    setTimeout(() => {
                        vendorGridContainer.innerHTML = data.html;
                        vendorGridContainer.style.opacity = '1';
                    }, 150);
                }
            })
            .catch(err => console.error(err));
        };

        inputs.forEach(input => {
            input.addEventListener('input', triggerFilter);
            input.addEventListener('change', triggerFilter);
        });

        // Price selector buttons inside sidebar
        const priceBtns = filterForm.querySelectorAll('.price-selector-btn');
        priceBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                if (btn.classList.contains('active')) {
                    btn.classList.remove('active');
                } else {
                    priceBtns.forEach(b => b.classList.remove('active'));
                    btn.classList.add('active');
                }
                triggerFilter();
            });
        });

        // Reset filter helper
        const btnReset = document.getElementById('btn-reset-filters');
        if (btnReset) {
            btnReset.addEventListener('click', () => {
                filterForm.reset();
                priceBtns.forEach(b => b.classList.remove('active'));
                triggerFilter();
            });
        }
    }

    // ----------------------------------------------------
    // Floating Notification Utility
    // ----------------------------------------------------
    function showNotification(type, message) {
        // Remove existing notification if present
        const oldToast = document.querySelector('.toast-notification.js-toast');
        if (oldToast) oldToast.remove();

        const toast = document.createElement('div');
        toast.className = `toast-notification js-toast ${type} animate-slide-in`;
        
        const iconHtml = type === 'success' 
            ? '<i class="fa-solid fa-circle-check"></i>' 
            : '<i class="fa-solid fa-triangle-exclamation"></i>';

        toast.innerHTML = `
            <div class="toast-icon">${iconHtml}</div>
            <div class="toast-content">
                <p class="toast-title">${type === 'success' ? 'Success' : 'Notice'}</p>
                <p class="toast-message">${message}</p>
            </div>
            <button class="toast-close">&times;</button>
        `;

        document.body.appendChild(toast);

        toast.querySelector('.toast-close').addEventListener('click', () => toast.remove());

        // Automatically hide after 4 seconds
        setTimeout(() => {
            if (toast) {
                toast.style.transform = 'translateX(100%)';
                toast.style.opacity = '0';
                toast.style.transition = 'all 0.4s ease';
                setTimeout(() => toast.remove(), 400);
            }
        }, 4000);
    }
});
