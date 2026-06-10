<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Account;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AccountController extends Controller
{
    public function index(): JsonResponse
    {
        $accounts = auth()->user()->accounts()->latest()->get();

        return response()->json($accounts);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name'    => ['required', 'string', 'max:255'],
            'type'    => ['required', 'in:cash,bank,credit'],
            'balance' => ['required', 'numeric', 'min:0'],
            'color'   => ['nullable', 'string', 'max:7'],
        ]);

        $account = auth()->user()->accounts()->create($validated);

        return response()->json($account, 201);
    }

    public function show(Account $account): JsonResponse
    {
        $this->authorize('view', $account);

        return response()->json($account);
    }

    public function update(Request $request, Account $account): JsonResponse
    {
        $this->authorize('update', $account);

        $validated = $request->validate([
            'name'    => ['sometimes', 'string', 'max:255'],
            'type'    => ['sometimes', 'in:cash,bank,credit'],
            'balance' => ['sometimes', 'numeric', 'min:0'],
            'color'   => ['nullable', 'string', 'max:7'],
        ]);

        $account->update($validated);

        return response()->json($account);
    }

    public function destroy(Account $account): JsonResponse
    {
        $this->authorize('delete', $account);

        $account->delete();

        return response()->json(['message' => 'Cuenta eliminada correctamente']);
    }
}