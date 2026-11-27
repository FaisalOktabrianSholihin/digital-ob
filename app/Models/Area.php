<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Area extends Model
{
    protected $fillable = ['nama', 'token', 'form_template_id', 'frekuensi', 'urutan', 'aktif'];

    protected function casts(): array
    {
        return ['aktif' => 'boolean'];
    }

    protected static function booted(): void
    {
        static::creating(function (Area $area) {
            if (blank($area->token)) {
                $area->token = Str::random(24);
            }
        });
    }

    public function formTemplate()
    {
        return $this->belongsTo(FormTemplate::class);
    }

    public function submissions()
    {
        return $this->hasMany(Submission::class);
    }

    /** Alamat yang tertanam di QR */
    public function scanUrl(): string
    {
        return route('scan.form', $this->token);
    }

    /** Shift yang harus diisi: harian = pagi & siang, mingguan = sekali seminggu */
    public function shifts(): array
    {
        return $this->frekuensi === 'mingguan' ? ['mingguan'] : ['pagi', 'siang'];
    }
}
