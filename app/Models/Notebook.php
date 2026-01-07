<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notebook extends Model
{
    public $timestamps = false;

    protected $table = 'notebook';

    protected $fillable = [
        'manufacturer',
        'type',
        'display',
        'memory',
        'harddisk',
        'videocontroller',
        'price',
        'processorid',
        'opsystemid',
        'pieces',
    ];

    public function processor()
    {
        return $this->belongsTo(Processor::class, 'processorid');
    }

    public function opsystem()
    {
        return $this->belongsTo(Opsystem::class, 'opsystemid');
    }
}
