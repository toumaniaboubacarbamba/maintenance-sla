<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    //
    protected $guarded = [];

    public function client() { return $this->belongsTo(Client::class); }
    public function slaLevel() { return $this->belongsTo(SlaLevel::class); }
    public function technician() { return $this->belongsTo(User::class, 'technician_id'); }
}
