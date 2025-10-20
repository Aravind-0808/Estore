<?php

namespace App\Http\Controllers;

use App\Models\TransactionLog;
use Illuminate\Http\Request;

class TransactionLogController extends Controller
{
    public function index()
    {
        $TransactionLogs = TransactionLog::with('transaction')->get();
        return view('admin.tables.transactionlog', compact('TransactionLogs'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'transaction_id' => 'required|exists:transactions,id',
            'action' => 'required|string|max:255',
            'details' => 'nullable|string',
        ]);

        TransactionLog::create($validated);

        return redirect()->route('transaction-logs.index')->with('success', 'Transaction Log created successfully!');
    }

    public function update(Request $request, TransactionLog $transactionLog)
    {
        $validated = $request->validate([
            'transaction_id' => 'required|exists:transactions,id',
            'action' => 'required|string|max:255',
            'details' => 'nullable|string',
        ]);

        $transactionLog->update($validated);

        return redirect()->route('transaction-logs.index')->with('success', 'Transaction Log updated successfully!');
    }

    public function destroy(TransactionLog $transactionLog)
    {
        $transactionLog->delete();

        return redirect()->route('transaction-logs.index')->with('success', 'Transaction Log deleted successfully!');
    }

    public function show(TransactionLog $transactionLog)
    {
        $transactionLog->load('transaction');
        return response()->json($transactionLog);
    }
}
