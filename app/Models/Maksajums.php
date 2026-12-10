<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Maksajums extends Model
{
    protected $table = 'maksajumi';
    protected $fillable = ['biedra_id', 'summa', 'datums', 'statuss'];
}
