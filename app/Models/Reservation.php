<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservation extends Model {
    protected $fillable = ['user_id', 'payment_id', 'staff_id', 'date', 'start_time', 'end_time', 'status'];
    
    public function customer() { return $this->belongsTo(User::class, 'user_id'); }
    public function staff() { return $this->belongsTo(User::class, 'staff_id'); }
    public function payment() { return $this->belongsTo(Payment::class); }
    
    // Relasi ke banyak meja melalui tabel pivot
    public function tables() {
        return $this->belongsToMany(Table::class, 'reservation_details', 'reservation_id', 'table_id');
    }
}
