<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pasakums extends Model
{
    protected $table = 'pasakumi';
    protected $fillable = ['nosaukums', 'datums', 'vietu_skaits'];
}
