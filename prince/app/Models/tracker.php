<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class tracker extends Model
{
    protected $table = 'tracker';
    protected $fillable = ['name', 'title', 'status'];
}
