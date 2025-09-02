<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Stores;

class StoresController extends Controller
{
    function index() {
        $stores = Stores::with('owner')->get();
        return view('stores.index' , compact('stores'));
        
    }
    function create() {
        $owners = \App\Models\Owners::all();
        return view('stores.create', compact('owners'));
    }
    function store(Request $request) {
        // Here you can add code to save the store to the database
        Stores::create([
             'store_name' => $request->store_name,
              'address' => $request->address,
                'owner' => $request->owner,

        ]);
        return redirect()->route('stores')->with('success', 'Store created successfully.');
    }
   function edit($id) {
    $owners = \App\Models\Owners::all(); // plural to match view variable
    $store = Stores::findOrFail($id);    // singular
    return view('stores.edit', compact('store', 'owners'));
}

    function updatenow(Request $request, $id) {
        $store = Stores::findOrFail($id);
        $store->update([
            'store_name' => $request->store_name,
            'address' => $request->address,
            'owner' => $request->owner,
        ]);
        return redirect()->route('stores')->with('success', 'Store updated successfully.');
    }
    function delete(Request $request, $id) {
        $store = Stores::find($id);
        $store->delete($store);
        return redirect()->route('stores')->with('success', 'Store deleted successfully.');
    }
}
