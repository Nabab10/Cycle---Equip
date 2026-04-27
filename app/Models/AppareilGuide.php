<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AppareilGuide extends Model
{

protected $fillable = [
    'appareil_id',
    'file_path',
    'file_name',
];
    public function appareil()
{
    return $this->belongsTo(Appareil::class);
}
}
