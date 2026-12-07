<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    protected $fillable = [
        'ticket_number', 'user_id', 'category_id', 'location_id', 'assigned_to',
        'title', 'description', 'photo_before', 'photo_after',
        'priority', 'status', 'handling_notes', 'rating', 'feedback', 'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'completed_at' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function location()
    {
        return $this->belongsTo(Location::class);
    }

    public function histories()
    {
        return $this->hasMany(ReportHistory::class)->latest();
    }

    public function statusBadge(): string
    {
        return match ($this->status) {
            'menunggu' => 'bg-gray-100 text-gray-800',
            'diverifikasi' => 'bg-blue-100 text-blue-800',
            'diproses' => 'bg-yellow-100 text-yellow-800',
            'selesai' => 'bg-green-100 text-green-800',
            'ditolak' => 'bg-red-100 text-red-800',
            default => 'bg-gray-100 text-gray-800',
        };
    }

    public function priorityBadge(): string
    {
        return match ($this->priority) {
            'rendah' => 'bg-slate-100 text-slate-700',
            'sedang' => 'bg-sky-100 text-sky-700',
            'tinggi' => 'bg-orange-100 text-orange-800',
            'darurat' => 'bg-red-100 text-red-800 font-bold',
            'selesai' => 'bg-green-100 text-green-800',
            default => 'bg-slate-100 text-slate-700',
        };
    }
}
