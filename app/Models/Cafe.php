<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cafe extends Model {
    protected $fillable = ['name', 'description'];
    public function branches() { return $this->hasMany(Branch::class); }
}
