<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{

    public function indexManager() {
        $managers = User::where('role_id', 2)->with('branch')->get();
        $branches = \App\Models\Branch::all(); 
        
        return view('managers.index', compact('managers', 'branches'));
    }

    public function storeManager(Request $request) {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'phone' => 'required',
            'branch_id' => 'nullable' 
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone, 
            'branch_id' => $request->branch_id, 
            'role_id' => 2, 
            'password' => \Illuminate\Support\Facades\Hash::make('password123'),
        ]);

        return back()->with('success', 'Manager Berhasil Ditambah! Password: password123');
    }

    public function destroyManager($id) {
        $user = User::findOrFail($id);
        $user->delete();
        
        return back()->with('success', 'Akun Manager berhasil dihapus!');
    }
}
