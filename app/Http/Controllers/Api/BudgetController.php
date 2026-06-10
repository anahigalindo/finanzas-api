<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Budget;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BudgetController extends Controller
{
    public function index(): JsonResponse
    {
        $budgets = auth()->user()->budgets()
            ->with('category')
            ->latest()
            ->get();

        return response()->json($budgets);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'amount'      => ['required', 'numeric', 'min:0.01'],
            'period'      => ['required', 'in:weekly,monthly'],
            'start_date'  => ['required', 'date'],
        ]);

        $budget = auth()->user()->budgets()->create($validated);

        return response()->json($budget->load('category'), 201);
    }

    public function show(Budget $budget): JsonResponse
    {
        $this->authorize('view', $budget);

        return response()->json($budget->load('category'));
    }

    public function update(Request $request, Budget $budget): JsonResponse
    {
        $this->authorize('update', $budget);

        $validated = $request->validate([
            'amount'     => ['sometimes', 'numeric', 'min:0.01'],
            'period'     => ['sometimes', 'in:weekly,monthly'],
            'start_date' => ['sometimes', 'date'],
        ]);

        $budget->update($validated);

        return response()->json($budget->load('category'));
    }

    public function destroy(Budget $budget): JsonResponse
    {
        $this->authorize('delete', $budget);

        $budget->delete();

        return response()->json(['message' => 'Presupuesto eliminado correctamente']);
    }

    public function status(): JsonResponse
    {
        $budgets = auth()->user()->budgets()->with('category')->get();

        $status = $budgets->map(function ($budget) {
            $start = $budget->start_date;
            $end   = $budget->period === 'monthly'
                ? $start->copy()->endOfMonth()
                : $start->copy()->addWeek();

            $spent = auth()->user()->transactions()
                ->where('category_id', $budget->category_id)
                ->where('type', 'expense')
                ->whereBetween('date', [$start, $end])
                ->sum('amount');

            $percentage = $budget->amount > 0
                ? round(($spent / $budget->amount) * 100, 2)
                : 0;

            return [
                'budget'     => $budget,
                'spent'      => $spent,
                'remaining'  => $budget->amount - $spent,
                'percentage' => $percentage,
                'exceeded'   => $spent > $budget->amount,
            ];
        });

        return response()->json($status);
    }
}