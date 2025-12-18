<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentDetail extends Model {
    protected $fillable = ['payment_id', 'time', 'method', 'status', 'total', 'image_proof'];
    public function payment() { return $this->belongsTo(Payment::class); }
}
