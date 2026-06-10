<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function summary(Request $request): JsonResponse
    {
        $month = $request->month ?? now()->month;
        $year  = $request->year ?? now()->year;

        $user = auth()->user();

        $income = $user->transactions()
            ->where('type', 'income')
            ->whereMonth('date', $month)
            ->whereYear('date', $year)
            ->sum('amount');

        $expense = $user->transactions()
            ->where('type', 'expense')
            ->whereMonth('date', $month)
            ->whereYear('date', $year)
            ->sum('amount');

        $balance = $user->accounts()->sum('balance');

        return response()->json([
            'month'   => $month,
            'year'    => $year,
            'income'  => $income,
            'expense' => $expense,
            'balance' => $balance,
            'saved'   => $income - $expense,
        ]);
    }

    public function byCategory(Request $request): JsonResponse
    {
        $month = $request->month ?? now()->month;
        $year  = $request->year ?? now()->year;

        $data = auth()->user()->transactions()
            ->with('category')
            ->select('category_id', DB::raw('SUM(amount) as total'))
            ->where('type', 'expense')
            ->whereMonth('date', $month)
            ->whereYear('date', $year)
            ->groupBy('category_id')
            ->get()
            ->map(fn($item) => [
                'category' => $item->category->name,
                'color'    => $item->category->color,
                'total'    => $item->total,
            ]);

        return response()->json($data);
    }

    public function timeline(Request $request): JsonResponse
    {
        $months = $request->months ?? 6;

        $data = collect(range($months - 1, 0))->map(function ($i) use ($months) {
            $date = now()->subMonths($i);

            $user = auth()->user();

            $income = $user->transactions()
                ->where('type', 'income')
                ->whereMonth('date', $date->month)
                ->whereYear('date', $date->year)
                ->sum('amount');

            $expense = $user->transactions()
                ->where('type', 'expense')
                ->whereMonth('date', $date->month)
                ->whereYear('date', $date->year)
                ->sum('amount');

            return [
                'month'   => $date->translatedFormat('M Y'),
                'income'  => $income,
                'expense' => $expense,
            ];
        });

        return response()->json($data);
    }
}