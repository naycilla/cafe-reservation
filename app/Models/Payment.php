<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model {
    protected $fillable = ['user_id', 'payment_time', 'status', 'grand_total'];
    public function staff() { return $this->belongsTo(User::class, 'user_id'); }
    public function paymentDetails() { return $this->hasMany(PaymentDetail::class); }
    public function details() { return $this->hasMany(PaymentDetail::class); }
    public function reservation()
    {
        return $this->hasOne(Reservation::class);
    }
}
