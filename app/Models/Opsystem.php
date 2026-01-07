<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Opsystem extends Model
{
    protected $table = 'opsystem';
    public $timestamps = false;

    protected $fillable = [
        'osname',
    ];
}
