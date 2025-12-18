<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Branch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class StaffController extends Controller
{
    public function index()
    {
        $managerBranchId = Auth::user()->branch_id;

        $staffs = User::where('role_id', 3)
                    ->where('branch_id', $managerBranchId)
                    ->with('branch')
                    ->latest()
                    ->get();

        $branches = Branch::where('id', $managerBranchId)->get();

        return view('managers.staff.index', compact('staffs', 'branches'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'phone' => 'required',
            'password' => 'required|min:6',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'branch_id' => Auth::user()->branch_id, 
            'role_id' => 3, 
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('employee.index')->with('success', 'Staff berhasil didaftarkan di cabang Anda!');
    }

    public function destroy($id)
    {
        $staff = User::findOrFail($id);
        $staff->delete();

        return redirect()->route('employee.index')->with('success', 'Akun staff berhasil dihapus!');
    }

    public function indexTable() {
    $managerBranchId = Auth::user()->branch_id;
    
    $tables = \App\Models\Table::where('branch_id', $managerBranchId)->get();
    $tableTypes = \App\Models\TableType::all(); 
    
    return view('managers.table.index', compact('tables', 'tableTypes'));
}

    public function storeTable(Request $request) {
        \App\Models\Table::create([
            'branch_id' => Auth::user()->branch_id,
            'table_type_id' => $request->table_type_id, // Tambahkan ini
            'number' => $request->number,              // Sesuaikan nama kolom
            'capacity' => $request->capacity,
            'status' => 'available'
        ]);
        return back()->with('success', 'Meja ditambah!');
    }

    public function destroyTable($id) {
        \App\Models\Table::findOrFail($id)->delete();
        return back()->with('success', 'Meja dihapus!');
    }
}