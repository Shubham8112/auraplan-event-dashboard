<?php

namespace App\Http\Controllers;

use App\Models\Budget;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BudgetController extends Controller
{
    private function verifyEventOwner(Event $event)
    {
        if ($event->user_id !== Auth::id()) {
            abort(403, 'Unauthorized.');
        }
    }

    private function getBudgetMetrics(Event $event)
    {
        $totalEstimated = $event->budgets()->sum('estimated_cost');
        $totalActual = $event->budgets()->sum('actual_cost');
        $budgetRemaining = $event->budget - $totalActual;
        $budgetPercentage = $event->budget > 0 ? min(round(($totalActual / $event->budget) * 100), 100) : 0;

        // Group actual costs by category for chart
        $byCategory = $event->budgets()
            ->selectRaw('category, sum(actual_cost) as total_actual, sum(estimated_cost) as total_estimated')
            ->groupBy('category')
            ->get();

        return [
            'event_budget' => $event->budget,
            'total_estimated' => $totalEstimated,
            'total_actual' => $totalActual,
            'remaining' => $budgetRemaining,
            'percentage' => $budgetPercentage,
            'by_category' => $byCategory
        ];
    }

    public function store(Request $request)
    {
        $request->validate([
            'event_id' => 'required|exists:events,id',
            'category' => 'required|string|max:100',
            'estimated_cost' => 'required|numeric|min:0',
            'actual_cost' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string|max:500',
        ]);

        $event = Event::findOrFail($request->event_id);
        $this->verifyEventOwner($event);

        $data = $request->all();
        if (empty($data['actual_cost'])) {
            $data['actual_cost'] = 0.00;
        }

        $budget = Budget::create($data);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Budget item added successfully.',
                'budget' => $budget,
                'metrics' => $this->getBudgetMetrics($event)
            ]);
        }

        return back()->with('success', 'Budget item added successfully.');
    }

    public function update(Request $request, $id)
    {
        $budget = Budget::findOrFail($id);
        $event = $budget->event;
        $this->verifyEventOwner($event);

        $request->validate([
            'category' => 'required|string|max:100',
            'estimated_cost' => 'required|numeric|min:0',
            'actual_cost' => 'required|numeric|min:0',
            'notes' => 'nullable|string|max:500',
        ]);

        $budget->update($request->all());

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Budget item updated successfully.',
                'budget' => $budget,
                'metrics' => $this->getBudgetMetrics($event)
            ]);
        }

        return back()->with('success', 'Budget item updated successfully.');
    }

    public function destroy(Request $request, $id)
    {
        $budget = Budget::findOrFail($id);
        $event = $budget->event;
        $this->verifyEventOwner($event);

        $budget->delete();

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Budget item deleted successfully.',
                'metrics' => $this->getBudgetMetrics($event)
            ]);
        }

        return back()->with('success', 'Budget item deleted successfully.');
    }
}
