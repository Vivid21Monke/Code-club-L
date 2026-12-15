<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Abonements extends Model
{
    public $timestamps = false;
    protected $table = 'subscriptions';
    protected $fillable = ['biedra_id', 'plana_id', 'sakuma_datums', 'beigu_datums'];

    public function plans()
    {
        return $this->belongsTo(DalibasPlans::class, 'plana_id');
    }
}
