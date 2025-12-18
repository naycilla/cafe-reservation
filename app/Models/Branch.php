<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Branch extends Model {
    protected $fillable = ['cafe_id', 'name', 'address', 'city', 'opening_time', 'closing_time'];
    public function cafe() { return $this->belongsTo(Cafe::class); }
    public function tables() { return $this->hasMany(Table::class); }
    public function users() { return $this->hasMany(User::class); }
}