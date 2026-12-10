<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Biedrs extends Model
{
    protected $table = 'biedri';
    protected $fillable = ['vards', 'uzvards', 'epasts', 'parole', 'loma'];
}
