<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Location extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'building',
        'floor',
        'code',
    ];

    public function complaints()
    {
        return $this->hasMany(Complaint::class, 'location_id');
    }
}
