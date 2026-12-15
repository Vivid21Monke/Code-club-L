<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DalibasPlans extends Model
{
    public $timestamps = false;
    protected $table = 'subscription-plans';
    protected $fillable = ['nosaukums', 'cena'];
}
