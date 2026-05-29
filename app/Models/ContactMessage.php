<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContactMessage extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama', 'email', 'subjek', 'jenis', 'pesan',
        'is_read', 'read_at', 'admin_notes',
    ];

    protected $casts = [
        'is_read' => 'boolean',
        'read_at' => 'datetime',
    ];

    public function scopeUnread($query)
    {
        return $query->where('is_read', false);
    }

    public function markAsRead(): void
    {
        $this->update([
            'is_read' => true,
            'read_at' => now(),
        ]);
    }

    public function getJenisLabelAttribute(): string
    {
        return match($this->jenis) {
            'kemitraan' => 'Kemitraan / MoU',
            'relawan'   => 'Menjadi Relawan',
            'donasi'    => 'Donasi / Sponsor',
            'layanan'   => 'Pertanyaan Layanan',
            'riset'     => 'Riset / Akademik',
            default     => 'Lainnya',
        };
    }
}
