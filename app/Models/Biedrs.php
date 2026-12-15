<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Biedrs extends Model
{
    public $timestamps = false;
    protected $table = 'users';
    protected $fillable = ['vards', 'uzvards', 'epasts', 'parole', 'loma'];
}
