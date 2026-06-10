<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $transactions = auth()->user()->transactions()
            ->with(['account', 'category'])
            ->when($request->type, fn($q) => $q->where('type', $request->type))
            ->when($request->category_id, fn($q) => $q->where('category_id', $request->category_id))
            ->when($request->account_id, fn($q) => $q->where('account_id', $request->account_id))
            ->when($request->from, fn($q) => $q->whereDate('date', '>=', $request->from))
            ->when($request->to, fn($q) => $q->whereDate('date', '<=', $request->to))
            ->latest('date')
            ->paginate(15);

        return response()->json($transactions);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'account_id'             => ['required', 'exists:accounts,id'],
            'category_id'            => ['required', 'exists:categories,id'],
            'destination_account_id' => ['nullable', 'exists:accounts,id'],
            'type'                   => ['required', 'in:income,expense,transfer'],
            'amount'                 => ['required', 'numeric', 'min:0.01'],
            'description'            => ['nullable', 'string', 'max:255'],
            'date'                   => ['required', 'date'],
            'is_recurring'           => ['boolean'],
        ]);

        $transaction = DB::transaction(function () use ($validated) {
            $transaction = auth()->user()->transactions()->create($validated);

            $account = $transaction->account;

            if ($validated['type'] === 'income') {
                $account->increment('balance', $validated['amount']);
            } elseif ($validated['type'] === 'expense') {
                $account->decrement('balance', $validated['amount']);
            } elseif ($validated['type'] === 'transfer') {
                $account->decrement('balance', $validated['amount']);
                $transaction->destinationAccount->increment('balance', $validated['amount']);
            }

            return $transaction;
        });

        return response()->json($transaction->load(['account', 'category']), 201);
    }

    public function show(Transaction $transaction): JsonResponse
    {
        $this->authorize('view', $transaction);

        return response()->json($transaction->load(['account', 'category']));
    }

    public function update(Request $request, Transaction $transaction): JsonResponse
    {
        $this->authorize('update', $transaction);

        $validated = $request->validate([
            'description'  => ['nullable', 'string', 'max:255'],
            'date'         => ['sometimes', 'date'],
            'is_recurring' => ['boolean'],
        ]);

        $transaction->update($validated);

        return response()->json($transaction->load(['account', 'category']));
    }

    public function destroy(Transaction $transaction): JsonResponse
    {
        $this->authorize('delete', $transaction);

        DB::transaction(function () use ($transaction) {
            if ($transaction->type === 'income') {
                $transaction->account->decrement('balance', $transaction->amount);
            } elseif ($transaction->type === 'expense') {
                $transaction->account->increment('balance', $transaction->amount);
            } elseif ($transaction->type === 'transfer') {
                $transaction->account->increment('balance', $transaction->amount);
                $transaction->destinationAccount->decrement('balance', $transaction->amount);
            }

            $transaction->delete();
        });

        return response()->json(['message' => 'Transacción eliminada correctamente']);
    }
}