<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Cafe;
use App\Models\Reservation;
use App\Models\Table;
use App\Models\TableType;
use App\Models\PaymentDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReservationController extends Controller
{

    public function create() {
        $cafes = Cafe::all(); 
        $tableTypes = TableType::all();

        return view('customer.reservasi_create', compact('cafes', 'tableTypes'));
    }
    
    public function store(Request $request) {
        $request->validate([
            'branch_id' => 'required',
            'table_ids' => 'required|array', // Bisa pilih banyak meja
            'date' => 'required|date',
            'start_time' => 'required',
        ]);

        // 1. Buat Reservasi (Status: Menunggu Pembayaran)
        $reservation = \App\Models\Reservation::create([
            'user_id' => Auth::id(),
            'date' => $request->date,
            'start_time' => $request->start_time,
            'end_time' => date('H:i:s', strtotime($request->start_time . ' +2 hours')),
            'status' => 'pending_payment',
        ]);

        // 2. Hubungkan ke banyak meja di tabel pivot
        $reservation->tables()->attach($request->table_ids);

        // 3. Buat Record Payment (DP)
        $payment = \App\Models\Payment::create([
            'status' => 'unpaid',
            'grand_total' => count($request->table_ids) * 50000, // Misal 50rb/meja
        ]);
        
        $reservation->update(['payment_id' => $payment->id]);

        return redirect()->route('reservasi.payment', $reservation->id);
    }

    public function history() {
        $reservations = \App\Models\Reservation::with(['tables', 'payment.details'])
            ->where('user_id', Auth::id())
            ->latest()
            ->get();
        return view('customer.history', compact('reservations'));
    }

    public function getBranches($cafe_id) {
        return response()->json(Branch::where('cafe_id', $cafe_id)->get());
    }

    public function getTables($branch_id) {
        return response()->json(Table::where('branch_id', $branch_id)
            ->where('status', 'available')->get());
    }

    public function indexStaff() {
        $user = Auth::user();
        
        $reservations = Reservation::with(['customer', 'tables', 'payment.paymentDetails'])
            ->whereHas('tables', function($q) use ($user) {
                $q->where('branch_id', $user->branch_id);
            })
            ->latest()
            ->get();
            
        return view('staff.reservations', compact('reservations'));
    }

    public function approve($id) {
        $res = \App\Models\Reservation::findOrFail($id);
        $res->update([
            'status' => 'confirmed',
            'staff_id' => Auth::id()
        ]);
        return back()->with('success', 'Reservasi Berhasil di-ACC!');
    }

    public function updateStatus(Request $request, $id) {
        $res = Reservation::with('tables')->findOrFail($id);
        
        // Jika tombol yang diklik adalah ACC
        if ($request->action == 'approve') {
            $res->update([
                'status' => 'confirmed', 
                'staff_id' => Auth::id()
            ]);
            
            // Otomatis ubah status semua meja yang dipesan menjadi 'booked'
            $res->tables()->update(['status' => 'booked']);
            
            return back()->with('success', 'Reservasi dikonfirmasi & meja telah di-book!');
        } 

        // Jika tombol yang diklik adalah TOLAK
        if ($request->action == 'reject') {
            $res->update(['status' => 'rejected']);
            
            return back()->with('error', 'Reservasi telah ditolak.');
        }
    }

    public function checkTables(Request $request) {
        $user = Auth::user();
        $date = $request->get('date', date('Y-m-d'));
        
        $tables = Table::where('branch_id', $user->branch_id)
            ->with('type') 
            ->get();
        
        $bookedTableIds = \App\Models\ReservationDetail::whereHas('reservation', function($q) use ($date) {
                $q->where('date', $date)
                ->where('status', 'confirmed');
            })
            ->pluck('table_id')
            ->toArray();

        return view('staff.check_tables', compact('tables', 'bookedTableIds', 'date'));
    }

    public function getTableTypes($branch_id) {
        $types = Table::where('branch_id', $branch_id)
                    ->with('type')
                    ->get()
                    ->pluck('type') 
                    ->unique('id'); 
                    
        return response()->json($types->values());
    }

    public function getTablesByType($branch_id, $type_id) {

        $tables = Table::where('branch_id', $branch_id)
                    ->where('table_type_id', $type_id)
                    ->where('status', 'available')
                    ->get();
                    
        return response()->json($tables);
    }


    public function paymentPage($id) {
        $reservation = Reservation::with('payment')->findOrFail($id);
        return view('customer.payment', compact('reservation'));
    }

    public function uploadPayment(Request $request, $id) {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg|max:2048', // Max 2MB
        ]);

        $reservation = Reservation::findOrFail($id);

        if ($request->hasFile('image')) {
            // Simpan file ke storage/app/public/bukti_bayar
            $path = $request->file('image')->store('bukti_bayar', 'public');

            // Update atau buat detail pembayaran
            PaymentDetail::create([
                'payment_id' => $reservation->payment_id,
                'time' => now(),
                'method' => 'Transfer Bank',
                'status' => 'pending_verification',
                'total' => $reservation->payment->grand_total,
                'image_proof' => $path,
            ]);

            // Update status reservasi agar Staff tahu sudah bayar
            $reservation->update(['status' => 'waiting_confirmation']);

            return redirect()->route('customer.dashboard')->with('success', 'Bukti bayar berhasil diupload! Tunggu konfirmasi staff.');
        }

        return back()->with('error', 'Gagal upload gambar.');
    }

    public function cancel($id) {
        $res = Reservation::with('tables')->findOrFail($id);
        
        $res->update(['status' => 'cancelled']);
        
        $res->tables()->update(['status' => 'available']);

        return back()->with('success', 'Reservasi berhasil dibatalkan.');
    }

    public function reschedule(Request $request, $id) {
        $request->validate([
            'date' => 'required|date|after_or_equal:today',
            'start_time' => 'required',
        ]);

        $res = Reservation::findOrFail($id);
        
        $res->update([
            'date' => $request->date,
            'start_time' => $request->start_time,
            'end_time' => date('H:i:s', strtotime($request->start_time . ' +2 hours')),
            'status' => 'waiting_confirmation' 
        ]);

        return back()->with('success', 'Jadwal berhasil diubah. Menunggu konfirmasi ulang dari staff.');
    }
}
