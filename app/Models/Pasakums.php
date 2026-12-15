<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pasakums extends Model
{
    public $timestamps = false;
    protected $table = 'events';
    protected $fillable = ['nosaukums', 'datums', 'vietu_skaits'];
}
