<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Owners;
use Illuminate\Support\Facades\Hash;

class OwnersController extends Controller

{
    function index(){
        $owners = Owners::get();
        
        return view('owners.index', compact('owners'));
    }   
    function create(){
        
        return view('owners.create');
    }
    function edit($id){
        $owners = Owners::findorFail($id);
        // dd($owners);
        return view('owners.edit', compact('owners'));
    }

    function updatenow($id){
        $owners = Owners::findorFail($id);
        return view('owners.edit', compact('owners'));
    }
    function store(Request $request) {
        // Here you can add code to save the owner to the databas
        Owners::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,   
            'phone' => $request->phone,
        ]);
        return redirect()->route('owners')->with('success', 'Owner created successfully.'); 
        
        function updatenow(Request $request, $id) {
            
            $owner = Owners::findOrFail($id);  // $id should come from route or request
            $owner->update([
                'name' => $request->name,
                'email' => $request->email,
                'password' => $request->filled('password') ? Hash::make($request->password) : $owner->password,
                'role' => $request->role,
                'phone' => $request->phone,
            ]);
            
            
            return redirect()->route('owners')->with('success', 'Owner updated successfully.');
        }
    }
    function delete(Request $request, $id) {
            $owner = Owners::find($id);
            $owner->delete($owner);
            return redirect()->route('owners')->with('success', 'Owner deleted successfully.');
        }
}