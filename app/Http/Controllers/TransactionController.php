<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index()
    {
        $transactions = Transaction::with(['customer', 'book'])->get();

        return response()->json([
            "success" => true,
            "message" => "Get All Transactions Successfully",
            "data" => $transactions
        ], 200);
    }

    public function store(Request $request)
    {
        $request->validate([
            'order_number' => 'required|string|max:255',
            'customer_id' => 'required|exists:users,id',
            'book_id' => 'required|exists:books,id',
            'total_amount' => 'required|numeric'
        ]);

        $transaction = Transaction::create($request->all());

        return response()->json([
            "success" => true,
            "message" => "Transaction Created Successfully",
            "data" => $transaction
        ], 201);
    }

    public function show($id)
    {
        $transaction = Transaction::with(['customer', 'book'])->find($id);

        if (!$transaction) {
            return response()->json([
                "success" => false,
                "message" => "Transaction Not Found"
            ], 404);
        }

        return response()->json([
            "success" => true,
            "message" => "Show Transaction Successfully",
            "data" => $transaction
        ], 200);
    }

    public function update(Request $request, $id)
    {
        $transaction = Transaction::find($id);

        if (!$transaction) {
            return response()->json([
                "success" => false,
                "message" => "Transaction Not Found"
            ], 404);
        }

        $request->validate([
            'order_number' => 'string|max:255',
            'customer_id' => 'exists:users,id',
            'book_id' => 'exists:books,id',
            'total_amount' => 'numeric'
        ]);

        $transaction->update($request->all());

        return response()->json([
            "success" => true,
            "message" => "Transaction Updated Successfully",
            "data" => $transaction
        ], 200);
    }

    public function destroy($id)
    {
        $transaction = Transaction::find($id);

        if (!$transaction) {
            return response()->json([
                "success" => false,
                "message" => "Transaction Not Found"
            ], 404);
        }

        $transaction->delete();

        return response()->json([
            "success" => true,
            "message" => "Transaction Deleted Successfully"
        ], 200);
    }
}