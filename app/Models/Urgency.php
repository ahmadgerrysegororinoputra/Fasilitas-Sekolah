<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Urgency extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'color',
    ];

    public function complaints()
    {
        return $this->hasMany(Complaint::class, 'urgency_id');
    }
}
