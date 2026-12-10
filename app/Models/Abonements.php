<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Abonements extends Model
{
    protected $table = 'abonementi';
    protected $fillable = ['biedra_id', 'plana_id', 'sakuma_datums', 'beigu_datums'];

    public function plans()
    {
        return $this->belongsTo(DalibasPlans::class, 'plana_id');
    }
}
