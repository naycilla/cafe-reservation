<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReservationDetail extends Model {
    protected $fillable = ['reservation_id', 'table_id'];

    public function reservation()
    {
        return $this->belongsTo(Reservation::class, 'reservation_id');
    }
    
    public function table()
    {
        return $this->belongsTo(Table::class, 'table_id');
    }
}