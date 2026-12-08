<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ComplaintFeedback extends Model
{
    use HasFactory;

    protected $table = 'complaint_feedbacks';

    protected $fillable = [
        'complaint_id',
        'user_id',
        'rating',
        'comment',
    ];

    public function complaint()
    {
        return $this->belongsTo(Complaint::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
