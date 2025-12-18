<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\Cafe;
use Illuminate\Http\Request;

class BranchController extends Controller
{
    public function index() {
        $branches = Branch::with('cafe')->get();
        $cafes = Cafe::all(); // Untuk dropdown pilih brand cafe
        return view('admin.branches.index', compact('branches', 'cafes'));
    }

    public function store(Request $request) {
        $request->validate([
            'cafe_id' => 'required',
            'name' => 'required',
            'address' => 'required',
            'city' => 'required',
            'opening_time' => 'required',
            'closing_time' => 'required' 
        ]);

        Branch::create($request->all());
        return back()->with('success', 'Cabang baru berhasil didaftarkan!');
    }

    public function destroy($id) {
        Branch::findOrFail($id)->delete();
        return back()->with('success', 'Cabang berhasil dihapus!');
    }
}