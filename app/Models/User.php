<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\DB;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function complaints()
    {
        return $this->hasMany(Complaint::class);
    }

    public function assignedComplaints()
    {
        return $this->hasMany(Complaint::class, 'assigned_to');
    }

    public function userNotifications()
    {
        return $this->hasMany(UserNotification::class, 'user_id');
    }

    public function pendingNotificationsCount(): int
    {
        if (in_array($this->role, ['guru', 'teknisi'], true)) {
            $row = DB::selectOne(
                "SELECT COUNT(*) AS total FROM complaints WHERE (assigned_to = ? OR (assigned_to IS NULL AND recipient_role = ?)) AND status IN ('menunggu', 'diproses')",
                [$this->id, $this->role]
            );

            return (int) ($row->total ?? 0);
        }

        if ($this->role === 'admin') {
            $row = DB::selectOne(
                "SELECT COUNT(*) AS total FROM complaints WHERE status = 'menunggu'"
            );

            return (int) ($row->total ?? 0);
        }

        $row = DB::selectOne(
            "SELECT COUNT(*) AS total FROM complaints WHERE user_id = ? AND status IN ('menunggu', 'diproses')",
            [$this->id]
        );

        return (int) ($row->total ?? 0);
    }

    public function getNotificationNotice(): ?string
    {
        $count = $this->pendingNotificationsCount();

        if ($count === 0) {
            return null;
        }

        if (in_array($this->role, ['guru', 'teknisi'], true)) {
            return "Perhatian: Anda memiliki {$count} pengaduan yang ditugaskan dan perlu ditindaklanjuti.";
        }

        if ($this->role === 'admin') {
            return "Perhatian: Terdapat {$count} pengaduan baru berstatus 'menunggu' yang belum diproses.";
        }

        return "Informasi: Anda memiliki {$count} pengaduan aktif yang sedang ditangani petugas.";
    }
}
