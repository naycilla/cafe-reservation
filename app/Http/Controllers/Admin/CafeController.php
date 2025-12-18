<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Cafe;
use Illuminate\Http\Request;

class CafeController extends Controller
{
    public function index() {
        $cafes = Cafe::all();
        return view('admin.cafes.index', compact('cafes'));
    }

    public function store(Request $request) {
        $request->validate(['name' => 'required', 'description' => 'required']);
        Cafe::create($request->all());
        return back()->with('success', 'Cafe Baru Berhasil Ditambah!');
    }

    public function update(Request $request, $id) {
        $cafe = Cafe::findOrFail($id);
        $cafe->update($request->all());
        return back()->with('success', 'Data Cafe Diperbarui!');
    }

    public function destroy($id) {
        Cafe::findOrFail($id)->delete();
        return back()->with('success', 'Cafe dihapus!');
    }
}