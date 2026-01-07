<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Processor extends Model
{
    protected $table = 'processor';
    public $timestamps = false;

    protected $fillable = [
        'manufacturer',
        'type',
    ];
}
