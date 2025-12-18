<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Table extends Model {
    protected $fillable = ['branch_id', 'table_type_id', 'number', 'capacity', 'status'];
    public function branch() { return $this->belongsTo(Branch::class); }
    public function type() { return $this->belongsTo(TableType::class, 'table_type_id'); }
}
