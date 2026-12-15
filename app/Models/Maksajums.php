<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Maksajums extends Model
{
    public $timestamps = false;
    protected $table = 'payments';
    protected $fillable = ['biedra_id', 'summa', 'datums', 'statuss'];
}
