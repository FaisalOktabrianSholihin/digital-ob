<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tugas extends Model
{
    protected $table = 'tugas';

    public const PRIORITAS = ['normal' => 'Normal', 'penting' => 'Penting', 'mendesak' => 'Mendesak'];
    public const WARNA = ['normal' => 'slate', 'penting' => 'amber', 'mendesak' => 'rose'];

    protected $fillable = [
        'area_id', 'dibuat_oleh', 'ditugaskan_ke', 'judul', 'deskripsi', 'prioritas', 'tenggat', 'status',
        'diselesaikan_oleh', 'diselesaikan_at', 'catatan_selesai',
    ];

    protected function casts(): array
    {
        return ['diselesaikan_at' => 'datetime'];
    }

    public function area()
    {
        return $this->belongsTo(Area::class);
    }

    public function pembuat()
    {
        return $this->belongsTo(User::class, 'dibuat_oleh');
    }

    public function petugas()
    {
        return $this->belongsTo(User::class, 'ditugaskan_ke');
    }

    public function penyelesai()
    {
        return $this->belongsTo(User::class, 'diselesaikan_oleh');
    }

    public function scopeTerbuka($q)
    {
        return $q->where('status', 'baru');
    }

    /** Urut: mendesak dulu, lalu tenggat terdekat */
    public function scopeUrut($q)
    {
        return $q->orderByRaw("case prioritas when 'mendesak' then 0 when 'penting' then 1 else 2 end")
            ->orderByRaw('tenggat is null')->orderBy('tenggat')->orderByDesc('id');
    }

    /** Hanya tugas yang boleh dilihat/dikerjakan petugas tsb (milik sendiri atau untuk semua). */
    public function scopeUntukPetugas($q, User $user)
    {
        return $q->where(fn ($w) => $w->whereNull('ditugaskan_ke')->orWhere('ditugaskan_ke', $user->id));
    }

    public function getTerlambatAttribute(): bool
    {
        return $this->status === 'baru' && $this->tenggat && $this->tenggat < today()->toDateString();
    }

    public function getWarnaAttribute(): string
    {
        return self::WARNA[$this->prioritas] ?? 'slate';
    }

    public function getPrioritasLabelAttribute(): string
    {
        return self::PRIORITAS[$this->prioritas] ?? $this->prioritas;
    }

    public function getTenggatFormatAttribute(): ?string
    {
        return $this->tenggat ? \Carbon\Carbon::parse($this->tenggat)->translatedFormat('d M Y') : null;
    }
}
