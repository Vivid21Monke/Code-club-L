<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pieteikums extends Model
{
    protected $table = 'pieteikumi';
    protected $fillable = ['biedra_id', 'pasakuma_id', 'datums'];
}
