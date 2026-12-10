<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DalibasPlans extends Model
{
    protected $table = 'dalibas_plani';
    protected $fillable = ['nosaukums', 'cena'];
}
