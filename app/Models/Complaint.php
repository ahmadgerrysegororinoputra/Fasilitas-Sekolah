<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Collection;

class Complaint extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'assigned_to',
        'title',
        'facility',
        'category_id',
        'location',
        'location_id',
        'recipient_role',
        'urgency',
        'urgency_id',
        'description',
        'photo',
        'status',
        'response',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function assignedUser()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function locationRef()
    {
        return $this->belongsTo(Location::class, 'location_id');
    }

    public function category()
    {
        return $this->belongsTo(FacilityCategory::class, 'category_id');
    }

    public function urgencyRef()
    {
        return $this->belongsTo(Urgency::class, 'urgency_id');
    }

    public function logs()
    {
        return $this->hasMany(ComplaintLog::class, 'complaint_id');
    }

    public function comments()
    {
        return $this->hasMany(ComplaintComment::class, 'complaint_id');
    }

    public function feedback()
    {
        return $this->hasOne(ComplaintFeedback::class, 'complaint_id');
    }

    public function scopeVisibleTo($query, User $user)
    {
        if ($user->role === 'siswa') {
            return $query->where('user_id', $user->id);
        }

        if (in_array($user->role, ['guru', 'teknisi'], true)) {
            return $query->where(function ($q) use ($user) {
                $q->where('assigned_to', $user->id)
                    ->orWhere(function ($q2) use ($user) {
                        $q2->whereNull('assigned_to')
                            ->where('recipient_role', $user->role);
                    });
            });
        }

        return $query;
    }

    /**
     * Hydrate a Complaint instance (with user & assignedUser relations) from a raw SQL row.
     */
    public static function hydrateFromRawRow(object $row): self
    {
        $complaint = new self();
        $complaint->forceFill([
            'id' => (int) $row->id,
            'user_id' => (int) $row->user_id,
            'assigned_to' => $row->assigned_to !== null ? (int) $row->assigned_to : null,
            'title' => $row->title,
            'facility' => $row->facility,
            'category_id' => isset($row->category_id) && $row->category_id !== null ? (int) $row->category_id : null,
            'location' => $row->location,
            'location_id' => isset($row->location_id) && $row->location_id !== null ? (int) $row->location_id : null,
            'recipient_role' => $row->recipient_role,
            'urgency' => $row->urgency ?? 'sedang',
            'urgency_id' => isset($row->urgency_id) && $row->urgency_id !== null ? (int) $row->urgency_id : null,
            'description' => $row->description,
            'photo' => $row->photo,
            'status' => $row->status,
            'response' => $row->response,
            'created_at' => $row->created_at,
            'updated_at' => $row->updated_at,
        ]);
        $complaint->exists = true;

        $reporter = new User();
        $reporter->forceFill([
            'id' => $row->reporter_id,
            'name' => $row->reporter_name,
            'email' => $row->reporter_email,
            'role' => $row->reporter_role,
        ]);
        $reporter->exists = true;
        $complaint->setRelation('user', $reporter);

        if ($row->assigned_user_id !== null) {
            $assignedUser = new User();
            $assignedUser->forceFill([
                'id' => $row->assigned_user_id,
                'name' => $row->assigned_user_name,
                'email' => $row->assigned_user_email,
                'role' => $row->assigned_user_role,
            ]);
            $assignedUser->exists = true;
            $complaint->setRelation('assignedUser', $assignedUser);
        } else {
            $complaint->setRelation('assignedUser', null);
        }

        return $complaint;
    }

    /**
     * Map an array of raw SQL rows into a Collection of hydrated Complaint instances.
     */
    public static function mapRawRows(array $rows): Collection
    {
        return collect($rows)->map(fn (object $row) => self::hydrateFromRawRow($row));
    }
}
