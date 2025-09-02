<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Transactions;

class TransactionsController extends Controller
{
    public function index() {
        $transactions = Transactions::with(['owner', 'store'])->get();
        return view('transactions.index', compact('transactions'));
        }
   public function create()
{
    $owners = \App\Models\Owners::all();
    $stores = \App\Models\Stores::all();
        //    dd($stores->toArray()); 
    return view('transactions.create', compact('owners', 'stores'));
}
    function store(Request $request) {
        // Here you can add code to save the transaction to the database
        Transactions::create([
             'title' => $request->title,
              'amount' => $request->amount,
                'owner_id' => $request->owner_id,
                'store_id' => $request->store_id,

        ]);
        return redirect()->route('transactions')->with('success', 'Transaction created successfully.');
    }
    function edit($id) {
        $transaction = Transactions::findOrFail($id);
        return view('transactions.edit', compact('transaction'));
         
    }
    function updatenow(Request $request, $id) {
        $transaction = Transactions::findOrFail($id);
        $transaction->update([
            'title' => $request->title,
            'amount' => $request->amount,
            'owner_id' => $request->owner_id,
            'store_id' => $request->store_id,
        ]);
        return redirect()->route('transactions')->with('success', 'Transaction updated successfully.');
    }
    function delete(Request $request, $id) {
        $transaction = Transactions::find($id);
        $transaction->delete($transaction);
        return redirect()->route('transactions')->with('success', 'Transaction deleted successfully.');
    }
    

}
